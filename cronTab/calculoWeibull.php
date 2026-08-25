<?php
use PHPFireStore\FireStoreApiClient;
use PHPFireStore\FireStoreDocument;
/*
* @author jsolano
* @date 2022-08-19
* @descripcion: consulta calculo weibull
*/
class principal {
    protected $conexion;
    protected $db;
    protected $params;
    protected $tabla_datos_inicial;
    protected $tabla_datos_cuartiles;
    protected $tabla_datos_weibull;
    protected $pasosproceso;
	protected $decimalesResultados = 1;

    function __construct() {
		error_reporting(-1);
		error_reporting(E_ALL);
		ini_set('error_reporting', E_ALL);
		chdir(__DIR__);
    	date_default_timezone_set('America/Bogota');
		include("conexionDB.php");
		require_once('../vendor/swiftmailer/swiftmailer/lib/swift_required.php');
		include('firestore.php');
		$this->db = new MySQL;
		$this->conexion = $this->db->connexion();
		$this->params = require_once('../config/params.php');
    }

	/*
    Descripcion: metodo para realizar calculo weibull
    Editor: jsolano
    Fecha: 2022-08-19
	*/
    public function fn_consulta_info() {set_time_limit(600);
        try {
			echo date('Y-m-d H:i:s')."\nInicio cron calculo weibull\n";
			mysqli_query($this->conexion, "START TRANSACTION");

			echo "\n<br/><pre><h1>=================================POR CLASE DE ACTIVO=================================</h1></pre>";
			$this->porClaseActivo();
			echo "\n<br/><pre><h1>=================================POR ACTIVO=================================</h1></pre>";
			$this->porActivo();

			mysqli_query($this->conexion, "COMMIT");
		  	echo "<br>\Fin cron cron calculo weibull.\n";
		}catch (Exception $e) {
			echo "\n Error en cron calculo weibull\n" . $e->errorMessage() . "\n";
			mysqli_query($this->conexion, "ROLLBACK");
		}
    }

	private function porActivo(){
        try {
			$query_tareapolitica = "
				SELECT 
					id_tarea_politica, id_tarea_teorica
				FROM tarea_politica 
				WHERE activate = 1 AND id_politica = ".$this->params['politicas_manto']['MPFV']."
-- and id_tarea_politica = 114
-- and id_tarea_teorica = 2952
-- limit 4
			";
			// echo"<pre>query_tareapolitica = ".$query_tareapolitica;//die;
			$consulta_tareapolitica = $this->db->consulta($query_tareapolitica);
			while($resultados_tareapolitica = $this->db->fetch_array($consulta_tareapolitica)){
// echo"<pre>resultados_tareapolitica = ";print_r($resultados_tareapolitica);// die;
				echo "\n<br/><pre><h2>=================================TAREA CARACTERIZADA $resultados_tareapolitica[id_tarea_teorica]=================================</h2></pre>";

				echo '\n<br/>id_tarea_politica : '.$resultados_tareapolitica['id_tarea_politica'];
				$query_tareapoliticazona = "
					SELECT
						id_tarea_politica, zona_maquina_tarea_politica.id_zona_maquina, zona_maquina.nombre AS zona_maquina
					FROM zona_maquina_tarea_politica 
					INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = zona_maquina_tarea_politica.id_zona_maquina
					WHERE zona_maquina_tarea_politica.activate = 1 AND id_tarea_politica = ".$resultados_tareapolitica['id_tarea_politica']."
				";
				// echo"<pre>query_tareapoliticazona = ".$query_tareapoliticazona;//die;
				$consulta_tareapoliticazona = $this->db->consulta($query_tareapoliticazona);
				while($resultados_tareapoliticazona = $this->db->fetch_array($consulta_tareapoliticazona)){
// echo"<pre>resultados_tareapoliticazona = ";print_r($resultados_tareapoliticazona);// die;
					echo "\n<br/><pre><h3>=========================================================ZONA MAQÚINA $resultados_tareapoliticazona[zona_maquina]=========================================================<h3></pre>";

					$query_activos = "
						SELECT DISTINCT
							tar.id_activo
						FROM tarea AS tar
						INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1
							AND tar_est.id_estado = ".$this->params['estado_cierre']."
						INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
							AND tar_pol.id_politica = ".$this->params['politicas_manto']['MPFV']."
						INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica 
						WHERE tar.activate = 1 
							AND tar_pol.id_tarea_politica = $resultados_tareapolitica[id_tarea_politica] 
							AND tar.id_zona_maquina = $resultados_tareapoliticazona[id_zona_maquina]
						ORDER BY tar.id_activo ASC
					";
					// echo"<pre>query_activos = ".$query_activos;//die;
					$consulta_activos = $this->db->consulta($query_activos);
					while($resultados_activos = $this->db->fetch_array($consulta_activos)){
// echo"<pre>resultados_activos = ";print_r($resultados_activos);// die;
						echo "\n<br/><pre><h4>==========================================================ACTIVO $resultados_activos[id_activo]=========================================================<h4></pre>";

						$query_tareapoliticatarea = "
							SELECT DISTINCT
								TRIM(act.codigo) AS codigo
								, (cla_act.nombre) AS clase_activo
								, par.referencia_inteligente
								, (par.nombre) AS parte
								, (CONCAT(TRIM(acc.nombre),' ',(CASE WHEN TRIM(par.nombre) IS NOT NULL THEN TRIM(par.nombre) ELSE TRIM(com.nombre) END))) AS tarea
								, tar.fecha_inicio AS fecha_inicio
								, EXTRACT(YEAR FROM tar.fecha_inicio) AS ano_inicio
								, EXTRACT(MONTH FROM tar.fecha_inicio) AS mes_inicio
								, EXTRACT(WEEK FROM tar.fecha_inicio) AS semana_inicio
								, EXTRACT(DAY FROM tar.fecha_inicio) AS dia_inicio
								, (zon.nombre) AS zona_maquina
								, var_ctrl.id_variable_control
								, (var_ctrl.nombre) AS variable_generacion_programa_mtto
								, tar.duracion_parte AS duracion
								, (est_arb.taxonomia) AS taxonomia_parte
								, tar_pol.id_tarea_politica
								, zon.id_zona_maquina
								, act.id_activo
								, cla_act.id_clase_activo
							FROM tarea AS tar
							INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1
								AND tar_est.id_estado = ".$this->params['estado_cierre']."
							INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
							INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica 
							INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion 
							LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
							LEFT JOIN parte_marca AS par_mar ON par_mar.parte_id = par.id_parte AND par_mar.activate = 1
							LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento 
							INNER JOIN zona_maquina AS zon ON zon.id_zona_maquina = tar.id_zona_maquina
							INNER JOIN activo AS act ON act.id_activo = tar.id_activo AND act.id_version_pesv = 1
							INNER JOIN parte_marca AS par_mar_act ON par_mar_act.parte_id = act.id_parte
								AND par_mar_act.id_parte_marca = act.id_parte_marca
							LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar_act.id_clase_activo
							INNER JOIN variable_control AS var_ctrl ON var_ctrl.id_variable_control = tar.id_variable_control
							LEFT JOIN estructura_arbol AS est_arb ON est_arb.id_estructura_arbol = par.id_estructura_arbol
							WHERE tar.activate = 1 
								AND tar_pol.id_tarea_politica = ".$resultados_tareapoliticazona['id_tarea_politica']." 
								AND zon.id_zona_maquina = ".$resultados_tareapoliticazona['id_zona_maquina']."
								AND tar.id_activo = ". $resultados_activos['id_activo']."
							ORDER BY tar.fecha_inicio ASC
						";
						// echo"<pre>query_tareapoliticatarea = ".$query_tareapoliticatarea;//die;
						$consulta_tareapoliticatarea = $this->db->consulta($query_tareapoliticatarea);
						$array_data = [];$pos = 0;$array_tarea_editar = [];$array_activos = [];						
						while($resultados_tareapoliticatarea = mysqli_fetch_array($consulta_tareapoliticatarea, MYSQLI_ASSOC)){
	// echo"<pre>resultados_tareapoliticatarea = ";print_r($resultados_tareapoliticatarea);

							$this->pasosproceso = '<li>Se filtran datos quitando negativos y blancos</li>';

							// SE QUITA REGISTROS CON DURACIÓN 0 O SIN DURACIÓN
							if($resultados_tareapoliticatarea['duracion'] && $resultados_tareapoliticatarea['duracion'] > 0){
								$array_data[$pos] = $resultados_tareapoliticatarea;
								$array_data[$pos]['nro'] = $pos+1;
								$pos++;
							}

							$array_tarea_editar[$resultados_tareapoliticatarea['id_tarea_politica']] = [
								'id_tarea_politica' => $resultados_tareapoliticatarea['id_tarea_politica'],
								'id_zona_maquina' => $resultados_tareapoliticatarea['id_zona_maquina'],
								'id_activo' => $resultados_tareapoliticatarea['id_activo'],
								'id_variable_control' => $resultados_tareapoliticatarea['id_variable_control'],
								'variable_generacion_programa_mtto' => $resultados_tareapoliticatarea['variable_generacion_programa_mtto'],
								'id_clase_activo' => $resultados_tareapoliticatarea['id_clase_activo'],
							];
							$array_activos[$resultados_tareapoliticatarea['id_activo']] = $resultados_tareapoliticatarea['codigo'];
						}
						
						$array_activos = [1];

						// echo "<pre>array_tarea_editar ";print_r($array_tarea_editar);
						// echo "<pre>array_data ";print_r($array_data);
						// echo "<pre>array_activos ";print_r($array_activos);
						// echo "\ncount array_data ".count($array_data);
						// die;
						
						// CASOS DE ACUERDO A LA CANTIDAD DE DATOS OBTENIDOS EN LA CONSULTA
						if (count($array_data) === 0) {
							$id_tarea_politica = $resultados_tareapoliticazona['id_tarea_politica'];
							$resultFuncion = $this->sinDatos($id_tarea_politica, $resultados_tareapoliticazona['zona_maquina']);
							// // echo "<pre>";print_r($resultFuncion);
						} else {
							$count = count($array_data ?? []);
							if($count == 1) {
								$resultFuncion = $this->unDato($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
								// echo "<pre>";print_r($resultFuncion);
							} else {
								if($count >= 2 && $count < 5) {
									$resultFuncion = $this->dosAcuatroDatos($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
									// echo "<pre>";print_r($resultFuncion);
								} else {
									$resultFuncion = $this->cincoDatos($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
									// echo "<pre>";print_r($resultFuncion);
								}
							}
						}
						// echo "<pre>tabla_resultados = ";print_r($resultFuncion['result']['array_tabla_data']['data_resultados']);
					}
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function porClaseActivo(){
        try {
			$query_tareapolitica = "
				SELECT 
					id_tarea_politica, id_tarea_teorica
				FROM tarea_politica 
				WHERE activate = 1 AND id_politica = ".$this->params['politicas_manto']['MPFV']."
-- and id_tarea_politica = 114
-- and id_tarea_teorica = 6376
-- limit 4
			";
			// echo"<pre>query_tareapolitica = ".$query_tareapolitica;//die;
			$consulta_tareapolitica = $this->db->consulta($query_tareapolitica);
			while($resultados_tareapolitica = $this->db->fetch_array($consulta_tareapolitica)){
// echo"<pre>resultados_tareapolitica = ";print_r($resultados_tareapolitica);// die;
				echo "\n<br/><pre><h2>=================================TAREA CARACTERIZADA $resultados_tareapolitica[id_tarea_teorica]=================================</h2></pre>";
				echo '\n<br/>id_tarea_politica : '.$resultados_tareapolitica['id_tarea_politica'];
				$query_tareapoliticazona = "
					SELECT
						id_tarea_politica, zona_maquina_tarea_politica.id_zona_maquina, zona_maquina.nombre AS zona_maquina
					FROM zona_maquina_tarea_politica 
					INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = zona_maquina_tarea_politica.id_zona_maquina
					WHERE zona_maquina_tarea_politica.activate = 1 AND id_tarea_politica = ".$resultados_tareapolitica['id_tarea_politica']."
				";
				// echo"<pre>query_tareapoliticazona = ".$query_tareapoliticazona;//die;
				$consulta_tareapoliticazona = $this->db->consulta($query_tareapoliticazona);
				while($resultados_tareapoliticazona = $this->db->fetch_array($consulta_tareapoliticazona)){
// echo"<pre>resultados_tareapoliticazona = ";print_r($resultados_tareapoliticazona);// die;
					echo "\n<br/><pre>=================================ZONA MAQÚINA $resultados_tareapoliticazona[zona_maquina]=========================================================</pre>";

					$query_tareapoliticatarea = "
						SELECT DISTINCT
							TRIM(act.codigo) AS codigo
							, (cla_act.nombre) AS clase_activo
							, par.referencia_inteligente
							, (par.nombre) AS parte
							, (CONCAT(TRIM(acc.nombre),' ',(CASE WHEN TRIM(par.nombre) IS NOT NULL THEN TRIM(par.nombre) ELSE TRIM(com.nombre) END))) AS tarea
							, tar.fecha_inicio AS fecha_inicio
							, EXTRACT(YEAR FROM tar.fecha_inicio) AS ano_inicio
							, EXTRACT(MONTH FROM tar.fecha_inicio) AS mes_inicio
							, EXTRACT(WEEK FROM tar.fecha_inicio) AS semana_inicio
							, EXTRACT(DAY FROM tar.fecha_inicio) AS dia_inicio
							, (zon.nombre) AS zona_maquina
							, var_ctrl.id_variable_control
							, (var_ctrl.nombre) AS variable_generacion_programa_mtto
							, tar.duracion_parte AS duracion
							, (est_arb.taxonomia) AS taxonomia_parte
							, tar_pol.id_tarea_politica
							, zon.id_zona_maquina
							, act.id_activo
							, cla_act.id_clase_activo
						FROM tarea AS tar
						INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1
							AND tar_est.id_estado = ".$this->params['estado_cierre']."
						INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
							AND tar_pol.id_politica = ".$this->params['politicas_manto']['MPFV']."
						INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica 
						INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion 
						LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
						LEFT JOIN parte_marca AS par_mar ON par_mar.parte_id = par.id_parte AND par_mar.activate = 1
						LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento 
						INNER JOIN zona_maquina AS zon ON zon.id_zona_maquina = tar.id_zona_maquina
						INNER JOIN activo AS act ON act.id_activo = tar.id_activo AND act.id_version_pesv = 1
						INNER JOIN parte_marca AS par_mar_act ON par_mar_act.parte_id = act.id_parte
							AND par_mar_act.id_parte_marca = act.id_parte_marca
						LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar_act.id_clase_activo
						INNER JOIN variable_control AS var_ctrl ON var_ctrl.id_variable_control = tar.id_variable_control
						LEFT JOIN estructura_arbol AS est_arb ON est_arb.id_estructura_arbol = par.id_estructura_arbol
						WHERE tar.activate = 1 AND tar_pol.id_tarea_politica = ".$resultados_tareapoliticazona['id_tarea_politica']." AND zon.id_zona_maquina = ".$resultados_tareapoliticazona['id_zona_maquina']."
						ORDER BY tar.fecha_inicio ASC
					";
					// echo"<pre>query_tareapoliticatarea = ".$query_tareapoliticatarea;//die;
					$consulta_tareapoliticatarea = $this->db->consulta($query_tareapoliticatarea);
					$array_data = [];$pos = 0;$array_tarea_editar = [];$array_activos = [];						
					while($resultados_tareapoliticatarea = mysqli_fetch_array($consulta_tareapoliticatarea, MYSQLI_ASSOC)){
// echo"<pre>resultados_tareapoliticatarea = ";print_r($resultados_tareapoliticatarea);

						$this->pasosproceso = '<li>Se filtran datos quitando negativos y blancos</li>';

						// SE QUITA REGISTROS CON DURACIÓN 0 O SIN DURACIÓN
						if($resultados_tareapoliticatarea['duracion'] && $resultados_tareapoliticatarea['duracion'] > 0){
							$array_data[$pos] = $resultados_tareapoliticatarea;
							$array_data[$pos]['nro'] = $pos+1;
							$pos++;
						}

						$array_tarea_editar[$resultados_tareapoliticatarea['id_tarea_politica']] = [
							'id_tarea_politica' => $resultados_tareapoliticatarea['id_tarea_politica'],
							'id_zona_maquina' => $resultados_tareapoliticatarea['id_zona_maquina'],
							'id_activo' => $resultados_tareapoliticatarea['id_activo'],
							'id_variable_control' => $resultados_tareapoliticatarea['id_variable_control'],
							'variable_generacion_programa_mtto' => $resultados_tareapoliticatarea['variable_generacion_programa_mtto'],
							'id_clase_activo' => $resultados_tareapoliticatarea['id_clase_activo'],
						];
						$array_activos[$resultados_tareapoliticatarea['id_activo']] = $resultados_tareapoliticatarea['codigo'];
					}
					
					$array_activos = [1,2];

					// echo "<pre>array_tarea_editar ";print_r($array_tarea_editar);
					// echo "<pre>array_data ";print_r($array_data);
					// echo "<pre>array_activos ";print_r($array_activos);
					// echo "\ncount array_data ".count($array_data);
					// die;
					
					// CASOS DE ACUERDO A LA CANTIDAD DE DATOS OBTENIDOS EN LA CONSULTA
					if (count($array_data) === 0) {
						$id_tarea_politica = $resultados_tareapoliticazona['id_tarea_politica'];
						$resultFuncion = $this->sinDatos($id_tarea_politica, $resultados_tareapoliticazona['zona_maquina']);
						// // echo "<pre>";print_r($resultFuncion);
					} else {
						$count = count($array_data ?? []);
						if($count == 1) {
							$resultFuncion = $this->unDato($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
							// echo "<pre>";print_r($resultFuncion);
						} else {
							if($count >= 2 && $count < 5) {
								$resultFuncion = $this->dosAcuatroDatos($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
								// echo "<pre>";print_r($resultFuncion);
							} else {
								$resultFuncion = $this->cincoDatos($array_data, $array_tarea_editar, $array_activos, $resultados_tareapoliticazona['zona_maquina']);
								// echo "<pre>";print_r($resultFuncion);
							}
						}
					}
					// echo "\n<br/><pre>tabla_resultados = ";print_r($resultFuncion['result']['array_tabla_data']['data_resultados']);
				}
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function sinDatos($id_tarea_politica, $zona_maquina){
        try {
			$query_frecuencia = "
				SELECT 
					id_tarea_politica, frecuencia.nombre AS frecuencia
				FROM tarea_politica_frecuencia
				INNER JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
				WHERE id_tarea_politica = $id_tarea_politica AND tarea_politica_frecuencia.activate = 1
			";
			// echo"<pre>frecuencia = ".$query_frecuencia;//die;
			$resultado_frecuencia = $this->db->consulta($query_frecuencia);
			while($resultado = $this->db->fetch_array($resultado_frecuencia)){
				$frecuencia = $resultado['frecuencia'];
			}

			return array('success' => 1, 'msg' => '<label>Se toma el criterio de vida util dado en la parametrización <u><em>'.$frecuencia.'</em></u> para la zona de máquina <u><em>'.$zona_maquina.'</em></u></label>');
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function unDato($array_data, $array_tarea_editar, $array_activos, $zona_maquina){
        try {
			$porcentaje = -10;
			$dato = str_replace(',','',$array_data[0]['duracion']);
			$MTBF = round($dato+($dato*($porcentaje/100)));

			$array_data_tareas_weibull[] = [
				'nro' => 1,
				'fecha_inicio' =>$array_data[0]['fecha_inicio'],
				'codigo' => $array_data[0]['codigo'],
				'tarea' => $array_data[0]['tarea'],
				'zona_maquina' => $array_data[0]['zona_maquina'],
				'variable_generacion_programa_mtto' => $array_data[0]['variable_generacion_programa_mtto'],
				'duracion' => number_format($array_data[0]['duracion'],1,'.',','),
			];

			$result['array_tabla_data']['variable_control'] = null;
			$result['array_tabla_data']['data_resultados'] = [
				'tbody' => [
					'0' => [
						'<b>Tiempo medio entre fallas (MTBF)</b>', number_format($MTBF, $this->decimalesResultados),
					],
					'1' => [
						'<b>Zona máquina</b>', $zona_maquina,
					],
				],
			];
			
			$this->pasosproceso.= '<li>Se obtienen resultados calculados</li>';


			// SE GUARDA INFORMACIÓN CALCULADA
			$TOC = 0;
			$MTBF = ROUND(str_replace(',','',$MTBF),0);
			$TMX = 0;
			// echo ' => TOC : '.$TOC.' MTBF : '.$MTBF.' TMX : '.$TMX;die;

			$resultSave = $this-> guardarCalculosWeibull($array_tarea_editar, $array_activos, $TOC, $MTBF, $TMX);
			if($resultSave['success'] == '0'){
				return array('success' => 0, 'msg' => '<label'.$resultSave['msg'].'</label>');
			}

			$result['array_tabla_data']['data_inicial'] = $this->tabla_datos_inicial;
			$result['array_tabla_data']['data_cuart'] = $this->tabla_datos_cuartiles;
			$result['array_tabla_data']['data_desv'] = $this->tabla_datos_weibull;
			$result['array_tabla_data']['pasosproceso'] = $this->pasosproceso;

			return array('success' => 1, 'result' => ($result));
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function dosAcuatroDatos($array_data, $array_tarea_editar, $array_activos, $zona_maquina){
        try {
			// Se obtiene maximo 5 datos para tener encuenta
			$array_data_duracion_inicial = [];$array_data_tareas_inicial = [];
			for($registro = 0; $registro <= 5; $registro++){
				if($array_data[$registro]){
					$array_data_tareas_inicial[] = [
						'nro' => ($registro+1),
						'fecha_inicio' => $array_data[$registro]['fecha_inicio'],
						'codigo' => $array_data[$registro]['codigo'],
						'tarea' => $array_data[$registro]['tarea'],
						'zona_maquina' => $array_data[$registro]['zona_maquina'],
						'variable_generacion_programa_mtto' => $array_data[$registro]['variable_generacion_programa_mtto'],
						'duracion' => number_format($array_data[$registro]['duracion'],1,'.',','),
					];

					$array_data_duracion_inicial[] = $array_data[$registro]['duracion'];
				}
			}
// echo "<pre>array_data_tareas_inicial = ";print_r($array_data_tareas_inicial);
// echo "<pre>array_data_duracion_inicial = ";print_r($array_data_duracion_inicial);

			$resultCuartiles = $this->cuartiles($array_data_duracion_inicial, $array_data_tareas_inicial);
// echo "<pre>resultCuartiles = ";print_r($resultCuartiles);

			if($resultCuartiles['t_r'] == 1){
				$resultFuncion = $this->unDato($array_data, $array_tarea_editar, $array_activos, $zona_maquina);
				return ($resultFuncion);
			}else{
				$promedio = (max($resultCuartiles['v_aux_d']) + min($resultCuartiles['v_aux_d'])) / 2;

				// Contar valores por debajo y encima del promedio
				$sumatoria1 = 0;
				$sumatoria2 = 0;
				$menores = 0;
				$mayores = 0;
				foreach($resultCuartiles['v_aux_d'] AS $valores){
					if($valores < $promedio){
						$menores++;
						$sumatoria1+= $valores;
					}

					if($valores > $promedio){
						$mayores++;
						$sumatoria2+= $valores;
					}
				}

				$cantdatos = count($resultCuartiles['v_aux_d']);
				if($menores == $mayores){
					$MTBF = array_sum($resultCuartiles['v_aux_d']) / $cantdatos;
				}else{
					if($menores > $mayores){
						$MTBF = $sumatoria1 / $menores;
					}else{
						$MTBF = $sumatoria2 / $mayores;
					}
				}

				if($promedio == 0){
					$MTBF = 0;
				}

				$result['array_tabla_data']['variable_control'] = null;
				$result['array_tabla_data']['data_resultados'] = [
					'tbody' => [
						'0' => [
							'<b>Tiempo medio entre fallas (MTBF)</b>', number_format($MTBF, $this->decimalesResultados),
						],
						'1' => [
							'<b>Zona máquina</b>', $zona_maquina,
						],
					],
				];
				$this->pasosproceso.= '<li>Se obtienen resultados calculados</li>';

				// SE GUARDA INFORMACIÓN CALCULADA
				$TOC = 0;
				$MTBF = ROUND(str_replace(',','',$MTBF),0);
				$TMX = 0;
				// echo ' => TOC : '.$TOC.' MTBF : '.$MTBF.' TMX : '.$TMX;die;

				$resultSave = $this->guardarCalculosWeibull($array_tarea_editar, $array_activos, $TOC, $MTBF, $TMX);
				if($resultSave['success'] == '0'){
					return json_encode(array('success' => 0, 'msg' => '<label'.$resultSave['msg'].'</label>'));exit;
				}

				$result['array_tabla_data']['data_inicial'] = $this->tabla_datos_inicial;
				$result['array_tabla_data']['data_cuart'] = $this->tabla_datos_cuartiles;
				$result['array_tabla_data']['data_desv'] = $this->tabla_datos_weibull;
				$result['array_tabla_data']['pasosproceso'] = $this->pasosproceso;

				return array('success' => 1, 'result' => ($result));
			}
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

    private function cincoDatos($array_data, $array_tarea_editar, $array_activos, $zona_maquina){
		try {
			$inicio_registros = count($array_data) - 35;

			// Se obtiene maximo 35 datos para tener encuenta
			$array_data_duracion_inicial = [];$array_data_tareas_inicial = [];
			for($registro = 0; $registro < count($array_data); $registro++){
				if($array_data[$registro]){
					// Si la cantidad de registros devueltosen la consulta es mayor que 35. Se guardan los ultimos 35.
					$count = count($array_data ?? []);
					if($count>35){
						if($registro>=$inicio_registros){
							$array_data_tareas_inicial[] = [
								'nro' => count($array_data_tareas_inicial) + 1,
								'fecha_inicio' => $array_data[$registro]['fecha_inicio'],
								'codigo' => $array_data[$registro]['codigo'],
								'tarea' => $array_data[$registro]['tarea'],
								'zona_maquina' => $array_data[$registro]['zona_maquina'],
								'variable_generacion_programa_mtto' => $array_data[$registro]['variable_generacion_programa_mtto'],
								// 'duracion' => number_format($array_data[$registro]['duracion'],1,'.',','),
								'duracion' => $array_data[$registro]['duracion'],
							];
							$array_data_duracion_inicial[] = $array_data[$registro]['duracion'];
						}
					}else{
						$array_data_tareas_inicial[] = [
							'nro' => count($array_data_tareas_inicial) + 1,
							'fecha_inicio' => $array_data[$registro]['fecha_inicio'],
							'codigo' =>$array_data[$registro]['codigo'],
							'tarea' => $array_data[$registro]['tarea'],
							'zona_maquina' => $array_data[$registro]['zona_maquina'],
							'variable_generacion_programa_mtto' => $array_data[$registro]['variable_generacion_programa_mtto'],
							// 'duracion' => number_format($array_data[$registro]['duracion'],1,'.',','),
							'duracion' => $array_data[$registro]['duracion'],
						];
						$array_data_duracion_inicial[] = $array_data[$registro]['duracion'];
					}
				}
			}
			$this->tabla_datos_inicial = $array_data_tareas_inicial;
// echo "<pre>array_data_tareas_inicial = ";print_r($array_data_tareas_inicial);
// echo "<pre>array_data_duracion_inicial = ";print_r($array_data_duracion_inicial);
// echo '\n<br/>data inicial';

// $v_aux_d = $array_data_duracion_inicial;
// $array_data_tareas_cuart = $array_data_tareas_inicial;
			$resultDesviacion = $this->desviacionstandart($array_data_duracion_inicial, $array_data_tareas_inicial, $array_data[0]['variable_generacion_programa_mtto']);
// echo "<pre>resultDesviacion = ";print_r($resultDesviacion);die;

			$count = count($resultDesviacion['array_data'] ?? []);
			if($count == 1){
				$resultFuncion = $this->unDato($resultDesviacion['ultima_data_tareas'], $array_tarea_editar, $array_activos, $zona_maquina);
				return ($resultFuncion);
			} else {
				if($count >= 2 && $count < 5) {
					$resultFuncion = $this->dosAcuatroDatos($resultDesviacion['ultima_data_tareas'], $array_tarea_editar, $array_activos, $zona_maquina);
					return ($resultFuncion);
				} else {
					$resultCuartiles = $this->cuartiles($resultDesviacion['array_data'], $resultDesviacion['ultima_data_tareas']);
// echo "<pre>resultCuartiles = ";print_r($resultCuartiles);die;

					if($resultCuartiles['t_r'] == 1){
						$resultFuncion = $this->unDato($resultDesviacion['ultima_data_tareas'], $array_tarea_editar, $array_activos, $zona_maquina);
						return ($resultFuncion);
					} else {
						if($resultCuartiles['t_r'] >= 2 && $resultCuartiles['t_r']<5){
							$promedio = (max($resultCuartiles['v_aux_d']) + min($resultCuartiles['v_aux_d'])) / 2;

							// Contar valores por debajo y encima del promedio
							$sumatoria1 = 0;
							$sumatoria2 = 0;
							$menores = 0;
							$mayores = 0;
							foreach($resultCuartiles['v_aux_d'] AS $valores){
								if($valores < $promedio){
									$menores++;
									$sumatoria1+= $valores;
								}

								if($valores > $promedio){
									$mayores++;
									$sumatoria2+= $valores;
								}
							}

							$cantdatos = count($resultCuartiles['v_aux_d']);
							if($menores == $mayores){
								$MTBF = array_sum($resultCuartiles['v_aux_d']) / $cantdatos;
							}else{
								if($menores > $mayores){
									$MTBF = $sumatoria1 / $menores;
								}else{
									$MTBF = $sumatoria2 / $mayores;
								}
							}

							if($promedio == 0){
								$MTBF = 0;
							}

							$result['array_tabla_data']['variable_control'] = null;
							$result['array_tabla_data']['data_resultados'] = [
								'tbody' => [
									'0' => [
										'<b>Tiempo medio entre fallas (MTBF)</b>', number_format($MTBF, $this->decimalesResultados),
									],
									'1' => [
										'<b>Zona máquina</b>', $zona_maquina,
									],
								],
							];
							$this->pasosproceso.= '<li>Se obtienen resultados calculados</li>';

							// SE GUARDA INFORMACIÓN CALCULADA
							$TOC = 0;
							$MTBF = ROUND(str_replace(',','',$MTBF),0);
							$TMX = 0;
							// echo ' => TOC : '.$TOC.' MTBF : '.$MTBF.' TMX : '.$TMX;die;

							$resultSave = $this-> guardarCalculosWeibull($array_tarea_editar, $array_activos, $TOC, $MTBF, $TMX);
							if($resultSave['success'] == '0'){
								return json_encode(array('success' => 0, 'msg' => '<label'.$resultSave['msg'].'</label>'));exit;
							}

							$result['array_tabla_data']['data_inicial'] = $this->tabla_datos_inicial;
							$result['array_tabla_data']['data_cuart'] = $this->tabla_datos_cuartiles;
							$result['array_tabla_data']['data_desv'] = $this->tabla_datos_weibull;
							$result['array_tabla_data']['pasosproceso'] = $this->pasosproceso;

							return array('success' => 1, 'result' => ($result));
						}else{
							if($resultCuartiles['t_r'] >= 5){
								$x = [];$ind=0;
								foreach($resultCuartiles['v_aux_d'] AS $key => $data){
									$x[$ind] = $ind + 1;
									$ind++;
								}

								// Ordenar los datos
								asort($resultCuartiles['v_aux_d']);
								$resultCuartiles['v_aux_d'] = array_values($resultCuartiles['v_aux_d']);

								$result = $this->fweibull($x, $resultCuartiles['v_aux_d'], $ind, $array_data[0]['variable_generacion_programa_mtto']);

								// SE GUARDA INFORMACIÓN CALCULADA
								$TOC = ROUND(str_replace(',','',$result['array_tabla_data']['data_resultados']['tbody'][1][7]),0);
								$MTBF = ROUND(str_replace(',','',$result['array_tabla_data']['data_resultados']['tbody'][1][3]),0);
								$TMX = ROUND(str_replace(',','',$result['array_tabla_data']['data_resultados']['tbody'][1][9]),0);
								// echo ' => TOC : '.$TOC.' MTBF : '.$MTBF.' TMX : '.$TMX;die;

								$resultSave = $this-> guardarCalculosWeibull($array_tarea_editar, $array_activos, $TOC, $MTBF, $TMX, $result);
								if($resultSave['success'] == '0'){
									return json_encode(array('success' => 0, 'msg' => '<label'.$resultSave['msg'].'</label>'));exit;
								}

								$result['array_tabla_data']['data_inicial'] = $this->tabla_datos_inicial;
								$result['array_tabla_data']['data_cuart'] = $this->tabla_datos_cuartiles;
								$result['array_tabla_data']['data_desv'] = $this->tabla_datos_weibull;
								$result['array_tabla_data']['pasosproceso'] = $this->pasosproceso;

								return array('success' => 1, 'result' => ($result));
							}
						}
					}
				}
			}
        } catch (Exception $e) {
            echo "Error al obtener revisiones: " . print_r($e->getMessage(), true);
        }
    }

	private function desviacionstandart($array_data_duracion, $array_data_tareas_cuart=null, $variable_generacion_programa_mtto=null){
        try {
			$this->pasosproceso.= '<li>Se aplica desviación estandar</li>';

			$cantdatos = count($array_data_duracion);
			$promedio = array_sum($array_data_duracion)/count($array_data_duracion); 

			$varianza = 0;
			foreach($array_data_duracion AS $data){
				$varianza = $varianza + pow(($data-$promedio),2);
			}

			if(($cantdatos-1) === 0){
				$varianza = 0;
			}else{
				$varianza = $varianza / ($cantdatos-1);
			}

			$probabilidad = 99.997;	//Dato en porcentaje dado en la implementación del sistema
			$distr_norm_estand_inv = 4; // Sigmas de desviación. Dato dado en la implementación del sistema DISTR.NORM.ESTAND.INV($probabilidad)
			$desv = sqrt($varianza);

			$Min = $promedio - $distr_norm_estand_inv * $desv / sqrt($cantdatos);
			$Max = $promedio + $distr_norm_estand_inv * $desv / sqrt($cantdatos);
// echo '<br/>desv: '.$desv.'<br/>Min : '.$Min.'<br/>Max : '.$Max;die;

			// SELECCIÓN DE DATOS
			$array_data = [];$ultima_data_tareas = [];$x = [];$ind=0;
			foreach($array_data_duracion AS $key => $data){
				if($data > $Min && $data < $Max){
					$array_data[$ind] = $data;
					$ultima_data_tareas[$ind] = $array_data_tareas_cuart[$key];
					$ultima_data_tareas[$ind]['nro'] = $ind + 1;
					$x[$ind] = $ind + 1;
					$ind++;
				}
			}

			if(!$ultima_data_tareas){
				echo "No hay datos entre el limite minímo ".number_format($Min,2)." y máximo ".number_format($Max, 2).") en el array de datos <pre>".print_r($array_data_duracion, true);
			}

			// Ordenar los datos
			foreach ($ultima_data_tareas as $key => $row) {
				$aux[$key] = $row['fecha_inicio'];
			}
			array_multisort($aux, SORT_ASC, $ultima_data_tareas);

			// agregar posicion nro al array
			$ultima_data_tareas_aux = [];
			foreach($ultima_data_tareas AS $key => $data){
				$ultima_data_tareas_aux[$key] = $data;
				$ultima_data_tareas_aux[$key]['nro'] = $key+1;
			}
			$ultima_data_tareas = $ultima_data_tareas_aux;
// echo "<pre>array_data = ";print_r($array_data);
// echo "<pre>ultima_data_tareas = ";print_r($ultima_data_tareas);

			$this->tabla_datos_weibull = $ultima_data_tareas;

			return array('array_data' => $array_data, 'ultima_data_tareas' => $ultima_data_tareas);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function cuartiles($array_data_duracion_inicial, $array_data_tareas_inicial){
        try {
			$error_aceptado = 60;

			// APLICACION CUARTILES
			$dato_referencia = end($array_data_duracion_inicial);
			// $dato_referencia = ($array_data_duracion_inicial[count($array_data_duracion_inicial)-1]+$array_data_duracion_inicial[count($array_data_duracion_inicial)-2]+$array_data_duracion_inicial[count($array_data_duracion_inicial)-3])/3;

			$cantdatos = count($array_data_duracion_inicial);
			$promedio = array_sum($array_data_duracion_inicial)/$cantdatos;
			$error = (($dato_referencia / $promedio)-1)*100;

			// Filtrar datos y obtener en 50% de ellos
			$t_r = '';$prom_datos = 0;$inicio = 0;$nro_cuartil = 1;
			if($dato_referencia > 0){
				while(!($error>=0 && $error<=$error_aceptado)){
// echo '\n<br/>error = '.$error;
					$inicio = floor($inicio);
					$u = 0;
					$sumatoria = 0;
					$array_data_tareas_cuart = [];
					$v_aux_d = [];
					for($f=$inicio;$f<$cantdatos;$f++){
// echo "<br>$f ".$array_data_duracion_inicial[$f];
						$v_aux_d[$u] = $array_data_duracion_inicial[$f];
						$sumatoria = $sumatoria + $array_data_duracion_inicial[$f];
						$array_data_tareas_cuart[$u] = $array_data_tareas_inicial[$f];
						$array_data_tareas_cuart[$u]['nro'] = count($array_data_tareas_cuart); // renumerar esta posicion
						$u++;
					}

					$this->pasosproceso.= '<li>Se aplica cuartil '.($nro_cuartil++).'</li>';
					$this->tabla_datos_cuartiles[] = $array_data_tareas_cuart;
					$t_r = $cantdatos-$inicio;
					$prom_datos = $sumatoria / $t_r;
					$error = abs((($dato_referencia/$prom_datos)-1)*100);
					$inicio = ($t_r/2)+$inicio;
				}
			}
// $this->pasosproceso.= '<li>Se aplica cuartiles pero los datos no cumplen el error aceptado</li>';
// echo "<pre>array_data_duracion_inicial = ";print_r($array_data_duracion_inicial);
// echo '\n<br/>cantdatos '.$cantdatos;
// echo '\n<br/>t_r '.$t_r;
// echo "<pre>array_data_tareas_cuart = ";print_r($array_data_tareas_cuart);
// echo "<pre>array_data_duracion_cuart = ";print_r($v_aux_d);
// echo '\n<br/>data cuartiles';
// die;
			$igual = 'no';
			// Si en el primer calculo paso de una vez
			if($t_r === ''){
				$t_r = $cantdatos;
				$igual = 'si';
				$array_data_tareas_cuart = array_values($array_data_tareas_inicial);
				$v_aux_d = $array_data_duracion_inicial; //----------se agrego en el ultimo cambio en el codigo
				$this->tabla_datos_cuartiles[] = $array_data_tareas_cuart;
				$this->pasosproceso.= '<li>Se aplica cuartil '.($nro_cuartil).'</li>';
			}

			// echo "<pre>array_data_tareas_cuart = ";print_r($array_data_tareas_cuart);
			// echo "<pre>v_aux_d = ";print_r($v_aux_d);
			return array('t_r' => $t_r, 'v_aux_d' => $v_aux_d, 'array_data_tareas_cuart' => $array_data_tareas_cuart, 'igual' => $igual);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
	}

	private function fweibull($x, $array_data, $datos, $var_control){
        try {
			$this->pasosproceso.= '<li>Se aplica función weibull</li>';

			$sumatoria = 0;$sumatoria1 = 0;$max = 0;
			foreach($array_data AS $key => $data){
				$sumatoria = $sumatoria + log($data);
				if($datos > 21){
					$b = $x[$key]/($datos+1);
				} else {
					$b = ($x[$key]-0.3)/($datos+0.4);
				}
				$sumatoria1 = $sumatoria1+log(-log(1-$b));
				
				if($data > $max){
					$max = $data;
				}
			}

			if($datos == 0){
				$xpromedio = 0;
				$ypromedio = 0;
			}else{
				$xpromedio = $sumatoria/$datos;
				$ypromedio = $sumatoria1/$datos;
			}

			$array_thead = [
				'N', 'Ti', 'LN(Ti)', 'F(Ti)','Yi','[LN(Ti)2]','(Yi)2','LN(Ti)*Yi','(Xi - Xmedia)','(Yi - Ymedia)',
				'(Xi - Xmedia)2','(Yi - Xmedia)2','X * Y','X2 * Y2'
			];

			$array_body = [];$decimales = 5;
			$suma1 = 0;$suma2 = 0;$suma3 = 0;$suma4 = 0;$suma5 = 0;$suma6 = 0;$suma7 = 0;
			$suma8 = 0;$suma9 = 0;$suma10 = 0;$suma11 = 0;$suma12 = 0;$suma13 = 0;$suma14 = 0;
			foreach($array_data AS $key => $data){
				$a = log($data);
				if($datos > 21){
					$b = $x[$key]/($datos+1);
				} else {
					$b = ($x[$key]-0.3)/($datos+0.4);
				}

				$c = number_format(log(-log(1-$b)), $decimales);
				$d = number_format(pow($a, 2), $decimales);
				$e = number_format(pow($c, 2), $decimales);
				$f = number_format($a * $c, $decimales);
				$g1 = number_format($a - $xpromedio, $decimales);
				$g2 = number_format($c - $ypromedio, $decimales);
				$c1 = number_format(pow($g1, 2), $decimales);
				$c2 = number_format(pow($g2, 2), $decimales);
				$d1 = number_format($g2 * $g1, $decimales);
				$d2 = number_format($c2 * $c1, $decimales);

				$array_body[$key] = [
					$x[$key],
					number_format($data,1,'.',','),
					number_format($a, $decimales),
					number_format($b, $decimales),
					$c,
					$d,
					$e,
					$f,
					$g1,
					$g2,
					$c1,
					$c2,
					$d1,
					$d2
				];
				$suma1 = $suma1 + $key;
				$suma2 = $suma2 + $data;
				$suma3 = $suma3 + $a;
				$suma4 = $suma4 + $b;
				$suma5 = $suma5 + $c;
				$suma6 = $suma6 + $d;
				$suma7 = $suma7 + $e;
				$suma8 = $suma8 + $f;
				$suma9 = $suma9 + $g1;
				$suma10 = $suma10 + $g2;
				$suma11 = $suma11 + $c1;
				$suma12 = $suma12 + $c2;
				$suma13 = $suma13 + $d1;
				$suma14 = $suma14 + $d2;
			}

			$array_tfoot = [
				$datos,
				number_format($suma2/($key+1), $decimales),
				number_format($suma3, $decimales),
				number_format($suma4, $decimales),
				number_format($suma5, $decimales),
				number_format($suma6, $decimales),
				number_format($suma7, $decimales),
				number_format($suma8, $decimales),
				number_format($suma9, $decimales),
				number_format($suma10, $decimales),
				number_format($suma11, $decimales),
				number_format($suma12, $decimales),
				number_format($suma13, $decimales),
				number_format($suma14,  $decimales),
			];

			if($datos == 0){
				$x4 = 0;
				$x5 = 0;
			}else{
				$x4 = (($suma8-$suma3*$suma5/$datos) / ($suma6-pow($suma3,2)/$datos));
				$x5 = $suma5/$datos-$x4*$suma3/$datos;
			}
			
			if($x4 == 0){
				$x6 = 0;
				$valor1 = 0;
				$valor2 = 0;
			}else{
				$x6 = exp(-$x5/$x4);
				$valor1 = (1+1/$x4)-0.001;
				$valor2 = (1+1/$x4)+0.001;
			}
			$x7 = 0;
			$AD4 = 1;

			// Se calcula otras columnas de la tabla distribución
			$array_varianza = [];$array_verosimilitud = [];
			foreach($array_data AS $key => $data){
				$array_varianza[$key] = 1-1/exp(pow((($data-$x7)/$x6),($x4)));
				$array_verosimilitud[$key] = pow(($array_body[$key][3] - $array_varianza[$key]),2)/$array_varianza[$key];
			}

			$query_gamma = "
				SELECT 
					gamma
				FROM tabla_gamma 
				WHERE valor between $valor1 AND $valor2
			";
			// echo"<pre>query_gamma = ".$query_gamma;//die;
			$consulta_gamma = $this->db->consulta($query_gamma);
			while($resultados_gamma = $this->db->fetch_array($consulta_gamma)){
				$gama = $resultados_gamma['gamma'];
			}

			$query_gamma2 = "
				SELECT 
					gamma
				FROM tabla_gamma 
				WHERE valor between ".((1+2/$x4)-0.001)." AND ".((1+2/$x4)+0.001)."
			";
			// echo"<pre>query_gamma = ".$query_gamma;//die;
			$consulta_gamma2 = $this->db->consulta($query_gamma2);
			while($resultados_gamma2 = $this->db->fetch_array($consulta_gamma2)){
				$gama2 = $resultados_gamma2['gamma'];
			}

			$array_tabla_data = [
				'variable_control' => $var_control,
				'data_weibull' => [ 
					'thead' => $array_thead,
					'tbody' => $array_body,
					'tfoot' => $array_tfoot
				],
				'data_resultados' => [
					'tbody' => [
						'0' => [
							// '<b>xMEDIA</b>', number_format($xpromedio, $this->decimalesResultados), 
							// '<b>yMEDIA</b>', number_format($ypromedio, $this->decimalesResultados),
							'<b>a (beta)</b>', number_format($x4, $this->decimalesResultados),
							'<b>b (pendiente)</b>', number_format($x5, $this->decimalesResultados),
							'<b>n (etha)</b>', number_format($x6, $this->decimalesResultados),
							'<b>Desviación Estandar</b>', number_format($x6 * pow($gama2 - pow($gama, 2), 0.5),$this->decimalesResultados),
							'<b>Coeficiente Correlación</b>', ($suma11*$suma12)>0?(number_format($suma13/pow(($suma11*$suma12),0.5),$this->decimalesResultados)):0,
						],
						'1' => [
							// '<b>To</b>',number_format($x7, $this->decimalesResultados),
							// '<b>Cmp/Cmc</b>', number_format($AD4, $this->decimalesResultados),
							'<b>Ji-Cuadrado (G-Fit)</b>', number_format(array_sum($array_verosimilitud), $this->decimalesResultados),
							'<b>Tiempo medio entre fallas (MTBF)</b>', $TMEC = number_format($x6+$x5*$gama, $this->decimalesResultados),
							'<b>Tiempo medio para fallar (MTTF)</b>', $MTTF = number_format($x7+$x6*$gama, $this->decimalesResultados),
							'<b>Tiempo óptimo(TOC)</b>', $TOC = ($x4>=1)?number_format(($x7+$x6)*pow(($AD4*1/($x4-1)),(1/$x4)),$decimalesResultados):number_format(0, $this->decimalesResultados),
							'<b>Tiempo máximo(TMX)</b>', $TMX = number_format($max, $this->decimalesResultados),							
						],
					],
				],
			];
			
			$this->pasosproceso.= '<li>Se obtienen resultados calculados</li>';

			return array('array_tabla_data' => $array_tabla_data, 'TMEC' => $TMEC);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	private function guardarCalculosWeibull($array_data, $array_activos, $TOC, $MTBF, $TMX, $result_weibull=null){
        try {
			$this->pasosproceso.= '<li>Se actualiza caracterización de la tarea y se guardan resultados calculados</li>';
			// return array('success' => 1, 'msg' => null);
// echo "<pre>result_weibull = ";print_r($result_weibull['array_tabla_data']['data_resultados']['tbody']);
// echo "beta ";print_r($result_weibull['array_tabla_data']['data_resultados']['tbody'][0][1]);
// echo "<pre>array_data = ";print_r($array_data);
// die('termina');
			foreach($array_data AS $idtareapolitica => $value){
				$query_politica = "
					SELECT 
						tarea_politica.id_politica, politica.nombre
					FROM tarea_politica
					INNER JOIN politica ON politica.id_politica = tarea_politica.id_politica
					WHERE id_tarea_politica = $idtareapolitica
				";
				// echo"<pre>query_politica = ".$query_politica;//die;
				$resultado_politica = $this->db->consulta($query_politica);
				while($resultado = $this->db->fetch_array($resultado_politica)){
					$id_politica = $resultado['id_politica'];
					$politica = $resultado['nombre'];
				}

				if($id_politica == $this->params['politicas_manto']['MPFV']){
					$query_variable = "
						SELECT 
							codigo, id_sistema_medida
						FROM variable_control
						WHERE id_variable_control = $value[id_variable_control]
					";
					// echo"<pre>query_variable = ".$query_variable;//die;
					$resultado_variable = $this->db->consulta($query_variable);
					while($resultado = $this->db->fetch_array($resultado_variable)){
						$codigo_variable = $resultado['codigo'];
						$id_sistema_medida_variable = $resultado['id_sistema_medida'];
					}

					// Guardar frecuencia $TOC
					$query_frecuencia = "
						INSERT INTO frecuencia(
							codigo
							,nombre
							,usuario_id
							,fecha_creacion
							,activate
							,id_variable_control
							,id_sistema_medida
							,valor
							,id_empresa
						)
						SELECT
							'".substr($codigo_variable.str_replace(',','',$TOC),0,6)."'  -- codigo
							,'".$TOC.' '.$value['variable_generacion_programa_mtto']."'  -- nombre
							,1  -- usuario_id
							,'".date('Y-m-d H:i:s')."' -- fecha_creacion
							,1  -- activate
							,$value[id_variable_control]  -- id_variable_control
							,$id_sistema_medida_variable -- id_sistema_medida
							,$TOC -- valor
							,1 -- id_empresa
						FROM frecuencia
						WHERE 0 = (
								SELECT count(id_frecuencia) FROM frecuencia
								WHERE valor = $TOC AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
							)
						LIMIT 1
					";
					// echo"<pre>query_frecuencia_toc = ".$query_frecuencia;//die;
					$resultado = $this->db->consulta($query_frecuencia);
					if(!isset($resultado)){
						echo "No se pudo crear frecuencia para calculo TOC : "; print_r($resultado, true);
						throw new Exception("No se pudo crear frecuencia para calculo TOC ".$resultado);
					}

					// Guardar frecuencia $MTBF
					$query_frecuencia = "
						INSERT INTO frecuencia(
							codigo
							,nombre
							,usuario_id
							,fecha_creacion
							,activate
							,id_variable_control
							,id_sistema_medida
							,valor
							,id_empresa
						)
						SELECT
							'".substr($codigo_variable.str_replace(',','',$MTBF),0,6)."'  -- codigo
							,'".$MTBF.' '.$value['variable_generacion_programa_mtto']."'  -- nombre
							,1  -- usuario_id
							,'".date('Y-m-d H:i:s')."' -- fecha_creacion
							,1  -- activate
							,$value[id_variable_control]  -- id_variable_control
							,$id_sistema_medida_variable -- id_sistema_medida
							,$MTBF -- valor
							,1 -- id_empresa
						FROM frecuencia
						WHERE 0 = (
							SELECT count(id_frecuencia) FROM frecuencia
							WHERE valor = $MTBF AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
						)
						LIMIT 1
					";
					// echo"<pre>query_frecuencia_mtbf = ".$query_frecuencia;//die;
					$resultado = $this->db->consulta($query_frecuencia);
					if(!isset($resultado)){
						echo "No se pudo crear frecuencia para calculo MTBF : "; print_r($resultado, true);
						throw new Exception("No se pudo crear frecuencia para calculo MTBF ".$resultado);
					}

					// Guardar frecuencia $TMX
					$query_frecuencia = "
						INSERT INTO frecuencia(
							codigo
							,nombre
							,usuario_id
							,fecha_creacion
							,activate
							,id_variable_control
							,id_sistema_medida
							,valor
							,id_empresa
						)
						SELECT
							'".substr($codigo_variable.str_replace(',','',$TMX),0,6)."'  -- codigo
							,'".$TMX.' '.$value['variable_generacion_programa_mtto']."'  -- nombre
							,1  -- usuario_id
							,'".date('Y-m-d H:i:s')."' -- fecha_creacion
							,1  -- activate
							,$value[id_variable_control]  -- id_variable_control
							,$id_sistema_medida_variable -- id_sistema_medida
							,$TMX -- valor
							,1 -- id_empresa
						FROM frecuencia
						WHERE 0 = (
							SELECT count(id_frecuencia) FROM frecuencia
							WHERE valor = $TMX AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
						)
						LIMIT 1
					";
					// echo"<pre>query_frecuencia_tmx = ".$query_frecuencia;//die;
					$resultado = $this->db->consulta($query_frecuencia);
					if(!isset($resultado)){
						echo "No se pudo crear frecuencia para calculo TMX : "; print_r($resultado, true);
						throw new Exception("No se pudo crear frecuencia para calculo TMX ".$resultado);
					}

					// Actualizar caracterización de la tarea
					$query_tareapoliticafrecuencia = "
						SELECT 
							id_frecuencia_esp
						FROM tarea_politica_frecuencia
						WHERE id_tarea_politica = $idtareapolitica AND activate = 1
					";
					// echo"<pre>query_tareapoliticafrecuencia = ".$query_tareapoliticafrecuencia;//die;
					$resultado_tareapoliticafrecuencia = $this->db->consulta($query_tareapoliticafrecuencia);
					while($resultado = $this->db->fetch_array($resultado_tareapoliticafrecuencia)){
						$id_frecuencia_esp = $resultado['id_frecuencia_esp'];
					}

					$update = "
						UPDATE tarea_politica_frecuencia 
							SET activate = 0
						WHERE id_tarea_politica = $idtareapolitica
					";
					// $edicion = $this->db->consulta($update);

					$insert_tarea_politica_frecuencia = "
						INSERT INTO tarea_politica_frecuencia (
							id_tarea_politica
							, fecha_creacion
							, usuario_id
							, activate
							, id_frecuencia
							, id_frecuencia_min
							, id_frecuencia_max
							, id_frecuencia_esp
						)VALUES(
							$idtareapolitica	-- id_tarea_politica
							,'".date('Y-m-d H:i:s')."'	-- fecha_creacion
							,1	-- usuario_id
							,1	-- activate
							,(
								SELECT id_frecuencia FROM frecuencia 
								WHERE valor = $MTBF AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
							)	-- id_frecuencia
							,(
								SELECT id_frecuencia FROM frecuencia 
								WHERE valor = $TOC AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
							) -- id_frecuencia_min 
							,(
								SELECT id_frecuencia FROM frecuencia 
								WHERE valor = $TMX AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable
							) -- id_frecuencia_max
							,".($id_frecuencia_esp?$id_frecuencia_esp:'null')."	-- id_frecuencia_esp
						);
					";
					// echo"<pre>insert_tarea_politica_frecuencia = ".$insert_tarea_politica_frecuencia;//die;
					// $resultado = $this->db->consulta($insert_tarea_politica_frecuencia);
					// if(!isset($resultado)){
						// echo "No se pudo crear frecuencia tarea politica para calculo : "; print_r($resultado, true);
						// throw new Exception("No se pudo crear frecuencia tarea politica ".$resultado);
					// }

					$beta = 'null';$pendiente = 'null';$etha = 'null';$desviacion_estandar = 'null';$coeficiente_correlacion = 'null';$ji_cuadrado = 'null';
					if($result_weibull['array_tabla_data']['data_resultados']['tbody']){
						$beta = str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][0][1]);
						$pendiente = str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][0][3]);
						$etha = str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][0][5]);
						$desviacion_estandar = ($result_weibull['array_tabla_data']['data_resultados']['tbody'][0][7] != 'nan')?str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][0][7]):0;
						$coeficiente_correlacion = str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][0][9]);
						$ji_cuadrado = str_replace(',','',$result_weibull['array_tabla_data']['data_resultados']['tbody'][1][1]);
					}

					// Si la informacion consulta es de un solo activo
					$count = count($array_activos ?? []);
					if($count == 1){
						$delete = "
							DELETE FROM tarea_politica_frecuencia_activo_weibull
							WHERE id_tarea_politica IN ($idtareapolitica) AND id_zona_maquina IN ($value[id_zona_maquina]) AND id_activo = $value[id_activo]
						";
						$resultado_delete = $this->db->consulta($delete);
						if(!isset($resultado_delete)){
							echo "No se pudo eliminar tarea_politica_frecuencia_activo_weibull : "; print_r($resultado_delete, true);
							throw new Exception("No se eliminar pudo tarea_politica_frecuencia_activo_weibull ".$resultado_delete);
						}

						$insert = "
							INSERT INTO tarea_politica_frecuencia_activo_weibull (
								id_tarea_politica
								, id_activo
								, id_zona_maquina
								, id_frecuencia
								, id_frecuencia_min
								, id_frecuencia_max
								, beta
								, pendiente
								, etha
								, desviacion_estandar
								, coeficiente_correlacion
								, ji_cuadrado
								, fecha_creacion
								, usuario_id
								, activate
							) VALUES (
								$idtareapolitica	--  id_tarea_politica
								, $value[id_activo]	-- id_activo
								, $value[id_zona_maquina]	-- id_zona_maquina
								, (
									SELECT id_frecuencia FROM frecuencia 
									WHERE valor = $MTBF AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
								)	-- id_frecuencia;
								, (
									SELECT id_frecuencia FROM frecuencia 
									WHERE valor = $TOC AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
								)	-- id_frecuencia_min
								, (
									SELECT id_frecuencia FROM frecuencia 
									WHERE valor = $TMX AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
								)	-- id_frecuencia_max
								, ".$beta."
								, ".$pendiente."
								, ".$etha."
								, ".$desviacion_estandar."
								, ".$coeficiente_correlacion."
								, ".$ji_cuadrado."
								, '".date('Y-m-d H:i:s')."'	-- fecha_creacion
								, 1		-- usuario_id
								, 1		-- activate
							);
						";
						// echo"<pre>insert = ".$insert;//die;
						$resultado = $this->db->consulta($insert);
						if(!isset($resultado)){
							echo "No se pudo crear tarea_politica_frecuencia_activo_weibull : "; print_r($resultado, true);
							throw new Exception("No se pudo crear tarea_politica_frecuencia_activo_weibull ".$resultado);
						}
					}else{
						if(!$value['id_clase_activo']){
							echo "\n<br/>El id activo ".$value[id_activo]." no tiene asociado clase de activo.";
						}else{
							// Si la informacion consulta es de una clase activo				
							$delete = "
								DELETE FROM tarea_politica_frecuencia_clase_activo_weibull 
								WHERE id_tarea_politica IN ($idtareapolitica) AND id_zona_maquina IN ($value[id_zona_maquina]) AND id_clase_activo = $value[id_clase_activo]
							";
							// echo"<pre>delete = ".$delete;//die;
							$resultado_delete = $this->db->consulta($delete);
							if(!isset($resultado_delete)){
								echo "No se pudo eliminar tarea_politica_frecuencia_clase_activo_weibull : "; print_r($resultado_delete, true);
								throw new Exception("No se eliminar pudo tarea_politica_frecuencia_clase_activo_weibull ".$resultado_delete);
							}

							$insert = "
								INSERT INTO tarea_politica_frecuencia_clase_activo_weibull (
									id_tarea_politica
									, id_clase_activo
									, id_zona_maquina
									, id_frecuencia
									, id_frecuencia_min
									, id_frecuencia_max
									, beta
									, pendiente
									, etha
									, desviacion_estandar
									, coeficiente_correlacion
									, ji_cuadrado
									, fecha_creacion
									, usuario_id
									, activate
								) VALUES (
									$idtareapolitica	--  id_tarea_politica
									, $value[id_clase_activo]	-- id_clase_activo
									, $value[id_zona_maquina]	-- id_zona_maquina
									, (
										SELECT id_frecuencia FROM frecuencia 
										WHERE valor = $MTBF AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
									)	-- id_frecuencia;
									, (
										SELECT id_frecuencia FROM frecuencia 
										WHERE valor = $TOC AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
									)	-- id_frecuencia_min
									, (
										SELECT id_frecuencia FROM frecuencia 
										WHERE valor = $TMX AND id_variable_control = $value[id_variable_control] AND id_sistema_medida = $id_sistema_medida_variable AND activate = 1
									)	-- id_frecuencia_max
									, ".$beta."
									, ".$pendiente."
									, ".$etha."
									, ".$desviacion_estandar."
									, ".$coeficiente_correlacion."
									, ".$ji_cuadrado."
									, '".date('Y-m-d H:i:s')."'	-- fecha_creacion
									, 1		-- usuario_id
									, 1		-- activate
								);
							";
							// echo"<pre>insert = ".$insert;//die;
							$resultado = $this->db->consulta($insert);
							if(!isset($resultado)){
								echo "No se pudo crear tarea_politica_frecuencia_clase_activo_weibull : "; print_r($resultado, true);
								throw new Exception("No se pudo crear tarea_politica_frecuencia_clase_activo_weibull ".$resultado);
							}
						}
					}
				}else{
					return array('success' => 0, 'msg' => '<label>No se actualiza información por que la política de la tarea es <u><em>'.$politica.'</em></u></label>');
				}
			}

			return array('success' => 1, 'msg' => null);
        } catch (Exception $e) {
            echo 'Excepción capturada: ',  $e->getMessage(), "\n";
        }
    }

	function crearCorreos($data_novedad, $numrev, $id_variable_control, $observacion){
        try {
			echo date('Y-m-d h:i:s')."\nInicio cron envio correos.\n";
			$identificacion = 14;
			// echo 'numrev '.$numrev;
			// echo "<pre>data_novedad = ";print_r($data_novedad); // die;

			$array_data = [];
			foreach($data_novedad AS $data){
				$array_data['id_empleado'] = $data[0]['id_empleado'];
				$array_data['empresa'] = $data[0]['empresa'];
				$array_data['fecha_reporte'] = $data[0]['fecha_reporte'];
				$array_data['codigo_activo'] = $this->db->fetch_array($this->db->consulta($data[0]['codigo']))['codigo'];
				$array_data['placa'] = $this->db->fetch_array($this->db->consulta($data[0]['placa']))['placa'];	
			}

			$query = "
				SELECT
					alerta.nombre_alerta, alerta.tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					alerta.id_empresa, emp.nombre AS empresa
				FROM alerta
				INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
				INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
				INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
				WHERE alerta.activate = 1 AND alerta.identificacion = ".$identificacion."

				UNION

				SELECT
					(
						select nombre_alerta FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS nombre_alerta,
					(
						select tiempo_referencia FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS tiempo_referencia,
					CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
					(
						select id_empresa FROM alerta 
						WHERE activate = 1 AND identificacion = $identificacion
					) AS id_empresa,
					(
						select emp.nombre FROM alerta 
						INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
						WHERE alerta.activate = 1 AND alerta.identificacion = $identificacion
					) AS empresa
				FROM empleado 
				WHERE empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> '' AND empleado.id_empleado=".$array_data['id_empleado']."
			"; 
			 // exit("<pre>".$query);

			$result = $this->db->consulta($query);
			$array_correos_empresa = [];
			foreach($result as $value) {
				$array_correos_empresa['nombre_alerta'] = $value['nombre_alerta'];
				$array_correos_empresa['tiempo_referencia'] = $value['tiempo_referencia'];
				$array_correos_empresa['empresa'] = $value['empresa'];
				$array_correos_empresa['destinatarios'][$value['correo_electronico']] = $value['nombre_destinatario'];
			}

			// echo "<pre>array_correos_empresa = ";print_r($array_correos_empresa);die;

			if(empty($array_correos_empresa)){
				exit('Cron no configurado');
			}

			$empleado = $this->db->fetch_array($this->db->consulta("SELECT CONCAT(TRIM(nombre),' ', TRIM(apellido)) AS empleado FROM empleado WHERE id_empleado = ".$array_data['id_empleado']));

			// echo "<pre>";print_r($array_data);die;

			$mensaje.= '<h2>'.date('Y-m-d').' LISTA NOVEDADES REPORTADAS EN LA REVISIÓN PREOPERACIONAL #'.$numrev.'</h2>
						<p>Buenos días estimado usuario <b><em>'.strtoupper($empleado['empleado']).'</em></b> de la empresa <b><em>'.strtoupper($array_data['empresa']).'</em></b>. A continuación se relacionan las novedades registradas en su revisión preoperacional.</b></p>
						<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
						  <tr>
							<th>NRO REVISIÓN</th>
							<th>FECHA REVISIÓN</th>
							<th>CÓDIGO ACTIVO</th>
							<th>PLACA</th>
							<th>NOVEDAD</th>
							<th>OBSERVACIÓN</th>
							<th>VARIABLE CONTROL</th>
							<th>VALOR VARIABLE CONTROL</th>
							<th>COMBUSTIBLE (GAL)</th>
						  </tr>';
			$data = 'N';
			foreach ($data_novedad as $key => $value) {
				$data = 'S';
				foreach($value AS $value1){
					$mensaje.= '<tr>
									<td align="center">'.$numrev.'</td>
									<td align="center">'.$array_data['fecha_reporte'].'</td>
									<td align="center">'.$array_data['codigo_activo'].'</td>
									<td align="center">'.$array_data['placa'].'</td>
									<td align="center">'.$value1['novedad'].'</td>
									<td align="center">'.$observacion.'</td>
									<td align="center">'.$this->db->fetch_array($this->db->consulta("SELECT nombre FROM variable_control WHERE id_variable_control = ".$id_variable_control))['nombre'].'</td>
									<td align="center">'.number_format($value1['kilometraje']).'</td>
									<td align="center">'.$value1['combustible'].'</td>
								</tr>';
				}
			}
			$mensaje.= "</table></center>";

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
				$this->sendMail($mensaje, $array_correos_empresa);
			}else{
				echo "No se envia correo por no existir revisiones preoperacionales";
			}

			echo "<br>____________________________________________________________________________________________________________________</br>";

		  	echo "\Fin cron envio correos.\n";
		}catch (Exception $e) {
			echo "\n Error Consulta informacion\n" . $e->errorMessage() . "\n";
		}
	}

    public function sendMail($miMensaje = null, $array_configuracion){		
    	try{
			echo "<pre>";print_r($array_configuracion);// die;
			// echo "<pre>";print_r($this->params);die;

			// Inicializamos el transporte
			$transport = Swift_SmtpTransport::newInstance(
				$this->params['correo_envio_cron']['Servidor'], $this->params['correo_envio_cron']['Puerto'], 'ssl'
			) // Puerto de salida SMTP
			->setUsername($this->params['correo_envio_cron']['Usuario'])
			->setPassword($this->params['correo_envio_cron']['Password']);

			// $array_configuracion['destinatarios']['jjsolano@sigmansas.co'] = 'John Jairo Solano';
			// echo "<pre>";print_r($array_configuracion['destinatarios']);die;

			$mailer = Swift_Mailer::newInstance($transport);// Inicializamos swiftmailer

			$message = Swift_Message::newInstance()// Instanciamos el mensaje
			->setSubject(date('Y-m-d')." ".$array_configuracion['nombre_alerta'])// Asunto del mensaje
			->setFrom(array($this->params['correo_envio_cron']['Usuario'] => 'Sigmansas - Administremos'))// Especificamos el remitente
			->setTo($array_configuracion['destinatarios'])// Especificamos el destinatario
			->setBody($miMensaje,'text/html');// Especificamos el cuerpo del mensaje indicando que es en formato HTML en el segundo parámetro
			// ->addPart('<q>Por favor utilice un cliente de correo compatible con HTML!!!!</q>', 'text/html');// Especificamos el cuerpo del mensaje alternativo

			$result = $mailer->send($message);// Enviamos el mensaje

			echo "<br/>correo enviado a los destinatarios: ";print_r($array_configuracion['destinatarios']);
		} catch (\Swift_TransportException $Ste) {
		    echo "\n Error envio correo\n" . "<pre>";print_r($Ste) . "\n";
		}
    }
}
$salida = new principal();
$salida->fn_consulta_info();