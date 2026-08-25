<?php

namespace app\models;
use Yii;
use yii\db\ActiveRecord;
use yii\db\Query;

class Consultas extends ActiveRecord{
	public $config_llantas;
	private $nodos;

	public function usuarioCreador($usuario_id){
    	if(!isset($usuario_id) && empty($usuario_id))
    		return false;

	    $query = (new Query())
	        ->select([
	        	'usuario' => "CONCAT(id_usuario,' - ',CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido)))",
	        ])
	        ->from('usuario_empleado')
	        ->join('INNER JOIN', 'usuario', 'usuario.id = usuario_empleado.id')
	        ->join('INNER JOIN', 'empleado', 'empleado.id_empleado = usuario_empleado.id_empleado')
	        ->andFilterWhere(['=', 'usuario_empleado.id', $usuario_id]);

		return $query->One();
	}

	public function correoAccidenteIncidente($datos_correo){
		$mensaje.= '<table width= "96%" border=1 cellspacing="1" cellpadding="0">
	                    <tr>
	                        <th width="50%" ></th>
	                        <th width="50%"></th>
	                    </tr>
	                    <tr align="center">
	                        <td colspan="2">
	                            <h2>'.date('Y-m-d').' '.strtoupper($datos_correo['tipo_reporte']).' #'.$datos_correo['id_registro'].' REPORTADO</h2>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td align="center" colspan="2">
	                            <p>Buenos días estimado cliente <b><em>'.$datos_correo['empresa'].'</em></b>. A continuación se detalla el accidente o incidente reportado por <b><em></em>'.$datos_correo['usuario_registrado'].'</b>.</b></p>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td align="center" colspan="2"><b>ID REGISTRO: </b>'.$datos_correo['id_registro'].'</td>
	                    </tr>
	                    <tr>
	                        <td align="center"><b>FECHA SUCESO: </b>'.$datos_correo['fecha_suceso'].'</td>
	                        <td align="center"><b>TIPO REPORTE: </b>'.strtoupper($datos_correo['tipo_reporte']).'</td>
	                    </tr>
	                    <tr>
	                        <td align="center"><b>LUGAR SUCESO: </b>'.strtoupper($datos_correo['lugar_suceso']).'</td>
	                        <td align="center"><b>ACTIVO: </b>'.$datos_correo['activo'].'</td>
	                    </tr>
	                    <tr>
	                        <td align="center"><b>EMPLEADO: </b> '.strtoupper($datos_correo['empleado']).'</td>
	                        <td align="center"><b>CAUSA: </b>'.$datos_correo['causa'].'</td>
	                    </tr>
	                    <tr>
	                        <td align="center" colspan="2"><b>DESCRIPCIÓN Ó HIPÓTESIS: </b>'.$datos_correo['descripcion'].'</td>
	                    </tr>

	                </table></center>
	                <em><br/><hr/>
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
           return $mensaje;
	}

	public function correoRevisionPreoperacional($datos_correo){
		$mensaje.= '<h2>'.date('Y-m-d').' LISTA NOVEDADES REPORTADAS EN LA REVISIÓN PREOPERACIONAL #'.$datos_correo['nro_revision'].'</h2>
					<p>Buenos días estimado usuario <b><em>'.$datos_correo['usuario_registrado'].'</em></b> de la empresa <b><em>'.Yii::$app->user->identity->empresa.'</em></b>. A continuación se relacionan las novedades registradas en su revisión preoperacional.</b></p>
					<center><table width= "96%" border=1 cellspacing="0" cellpadding="0">
					  <tr>
						<th>NRO REVISIÓN</th>
						<th>FECHA REVISIÓN</th>
						<th>CÓDIGO ACTIVO</th>
						<th>PLACA</th>
						<th>NOVEDAD</th>
						<th>OBSERVACIÓN NOVEDAD</th>
						<th>VARIABLE CONTROL</th>
						<th>VALOR VARIABLE CONTROL</th>
						<th>COMBUSTIBLE (GAL)</th>
						<th>OPERADOR</th>
						<th>OBSERVACIÓN REVISIÓN</th>
					  </tr>';
		$contador=0;
		foreach ($datos_correo['novedad'] as $key => $value) {
			$mensaje.= '<tr>
							<td align="center">'.$datos_correo['nro_revision'].'</td>
							<td align="center">'.$datos_correo['fecha_reporte'].'</td>                  
							<td align="center">'.$datos_correo['codigo'].'</td>                     
							<td align="center">'.$datos_correo['placa'].'</td>                      
							<td align="center">'.$datos_correo['novedad'][$contador].'</td>                              
							<td align="center">'.$datos_correo['instruccion_recibida'][$contador].'</td>
							<td align="center">'.$datos_correo['variable_control'].'</td>
							<td align="center">'.number_format($datos_correo['valor_variable'],1).'</td>
							<td align="center">'.number_format($datos_correo['combustible'],1).'</td>
							<td align="center">'.$datos_correo['id_empleado_operador'].'</td>
							<td align="center">'.$datos_correo['observaciones'].'</td>  
						</tr>';
		   $contador=$contador+1;
		}
		$mensaje.= '</table></center>
					<em><br/><hr/>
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
		return $mensaje;
	}

    public function consultarDestinatariosCorreos($id_empleado=null,$identificacion){
    	$cond='';
    	if($id_empleado){
    		$cond="UNION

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
				) AS empresa,
				null AS chat_id_telegram
			FROM empleado 
			WHERE empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> '' AND empleado.id_empleado=$id_empleado";
    	};

    	$query = "
			SELECT
				alerta.nombre_alerta, alerta.tiempo_referencia,
				CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
				alerta.id_empresa, emp.nombre AS empresa,
				usuario.chat_id_telegram
			FROM alerta
			INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
			INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
			LEFT JOIN usuario_empleado ON usuario_empleado.id_empleado = empleado.id_empleado
			LEFT JOIN usuario ON usuario.id = usuario_empleado.id AND usuario.activate = 1
			INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
			WHERE alerta.activate = 1 AND alerta.identificacion = ".$identificacion." ".$cond."
		"; 
		 // exit("<pre>".$query);

		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_correos_empresa = [];
		foreach ($result as  $value) {
			$array_correos_empresa[$value['id_empresa']]['nombre_alerta'] = $value['nombre_alerta'];
			$array_correos_empresa[$value['id_empresa']]['tiempo_referencia'] = $value['tiempo_referencia'];
			$array_correos_empresa[$value['id_empresa']]['empresa'] = $value['empresa'];
			$array_correos_empresa[$value['id_empresa']]['destinatarios'][$value['correo_electronico']] = $value['nombre_destinatario'];
			$array_correos_empresa[$value['id_empresa']]['telegram'][$value['chat_id_telegram']] = $value['chat_id_telegram'];
		}
		return $array_correos_empresa;
    }

    public function lista_ciudades(){
		$query = "
			SELECT de.id_departamento, de.nombre AS departamento, ci.id_ciudad, ci.nombre AS ciudad
			FROM departamento AS de
			INNER JOIN ciudad AS ci ON ci.id_departamento = de.id_departamento AND ci.activate = 1
			WHERE de.activate = 1
			ORDER BY 2, 4			
    	";
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_ciudades = [];
		foreach ($result as  $value) {
			$array_ciudades[ucfirst($value['departamento'])][$value['id_ciudad']] = ucfirst($value['ciudad']);
		}
		return $array_ciudades;
    }

    public function lista_localidades($id = null){
    	$cond_id = "";
    	if($id)
    		$cond_id = "AND lo.id_localidad = $id";

		$query = "
			SELECT de.id_departamento, de.nombre AS departamento, ci.id_ciudad, ci.nombre AS ciudad, 
				lo.id_localidad, lo.nombre AS localidad
			FROM departamento AS de
			INNER JOIN ciudad AS ci ON ci.id_departamento = de.id_departamento AND ci.activate = 1
			INNER JOIN localidad AS lo ON lo.id_ciudad = ci.id_ciudad
			WHERE de.activate = 1 $cond_id
			ORDER BY 2, 4			
    	";
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_ciudades = [];
		foreach ($result as  $value) {
			$array_ciudades[$value['id_localidad']] = ucfirst($value['departamento']).' - '.ucfirst($value['ciudad']).' - '.ucfirst($value['localidad']);;
		}
		return $array_ciudades;
    }

    public function lista_tematicas_bitacora(){
		$query = "
			SELECT
				id_subproceso, tematica_bitacora.id_tematica_bitacora, nombre, nivel, tematica_bitacora_padre_id
			FROM tematica_bitacora
			LEFT JOIN `tematica_bitacora_subproceso` ON tematica_bitacora_subproceso.id_tematica_bitacora = tematica_bitacora.id_tematica_bitacora 
				AND tematica_bitacora_subproceso.activate = 1
			WHERE tematica_bitacora.activate = 1 AND nivel = 1
			ORDER BY nivel, tematica_bitacora.id_tematica_bitacora
    	";
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array = [];
		foreach($result AS $data){
			$id1 = $data['id_tematica_bitacora'];
			$no1 = $data['nombre'];
			$array[$data['id_subproceso']][$id1]['nombre'] = $no1;
			$query = "
				SELECT
					id_tematica_bitacora, nombre, nivel, tematica_bitacora_padre_id
				FROM tematica_bitacora
				WHERE activate = 1 AND nivel = 2 AND tematica_bitacora_padre_id = $id1
				ORDER BY nivel, id_tematica_bitacora
			";
			$result2 = Yii::$app->db->createCommand($query)->queryAll();
			foreach($result2 AS $data2){
				$id2 = $data2['id_tematica_bitacora'];
				$no2 = $data2['nombre'];
				$array[$data['id_subproceso']][$id1][$id2]['nombre'] = $no2;
				$query = "
					SELECT
						id_tematica_bitacora, nombre, nivel, tematica_bitacora_padre_id
					FROM tematica_bitacora
					WHERE activate = 1 AND nivel = 3 AND tematica_bitacora_padre_id = $id2
					ORDER BY nivel, id_tematica_bitacora
				";
				$result3 = Yii::$app->db->createCommand($query)->queryAll();
				foreach($result3 AS $data3){
					$id3 = $data3['id_tematica_bitacora'];
					$no3 = $data3['nombre'];
					$array[$data['id_subproceso']][$id1][$id2][$id3]['nombre'] = $no3;
				}
			}
		}

		return $array;		
    }

    public function vehiculosEmpresa($clas, $id_activo=null, $id_estado=null){
    	$cond_activo ='';
    	if($id_activo){
    		$cond_activo = " id_activo IN ($id_activo) AND ";
    	}
		
		$cond_estado = ' activo.activate IN (1) AND ';
	    if($id_estado){
    		$cond_estado = " activo.activate IN ($id_estado) AND ";
    	}

		// $cond_class = "";
		// if($clas){
			// $cond_class = " AND tipo_activo.clasificacion = '$clas'";
		// }

 		$cond_class = "";
		if($clas == 'EMPLEADO'){
			$cond_class = " AND tipo_activo.id_tipo_activo = 0 AND tipo_activo.clasificacion = '$clas'";
		}
		if($clas == 'EQUIPO'){
			$cond_class = " AND tipo_activo.id_tipo_activo > 0 AND tipo_activo.clasificacion = '$clas'";
		}

    	$query = "
			SELECT 
				tipo_activo.id_tipo_activo,
				tipo_activo.nombre,
				activo.id_activo,
	      		CASE WHEN activo.placa IS NULL OR activo.placa = '' THEN concat(upper(activo.codigo),' - ',upper(activo.nombre))
	      		ELSE concat(upper(activo.codigo),' - ',upper(activo.placa),' - ',upper(activo.nombre)) END AS nombre_activo
			FROM activo
			INNER JOIN tipo_activo ON activo.id_tipo_activo = tipo_activo.id_tipo_activo AND tipo_activo.activate = 1 $cond_class
			WHERE $cond_activo $cond_estado activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." 
			AND activo.usuario_id IN (
			    SELECT
			        usu.id
			    FROM usuario AS usu
			    INNER JOIN usuario_empleado AS usu_emp ON usu.id = usu_emp.id
			    INNER JOIN empleado AS emp ON emp.id_empleado = usu_emp.id_empleado -- AND emp.activate = 1
			    INNER JOIN empleado_cargo AS emp_car ON emp_car.id_empleado = emp.id_empleado
			    INNER JOIN cargo AS car ON car.id_cargo = emp_car.id_cargo AND car.activate = 1
			    INNER JOIN area AS are ON are.id_area = car.id_area AND are.activate = 1
			    INNER JOIN sucursal AS suc ON suc.id_sucursal = are.id_sucursal AND suc.activate = 1
			    -- INNER JOIN ciudad AS ciu ON ciu.id_ciudad = suc.id_ciudad AND ciu.activate = 1
				INNER JOIN localidad AS loc ON loc.id_localidad = suc.id_localidad AND loc.activate = 1
				INNER JOIN ciudad AS ciu ON ciu.id_ciudad = loc.id_ciudad AND ciu.activate = 1
			    INNER JOIN empresa AS empr ON empr.id_empresa = suc.id_empresa AND empr.activate = 1
					AND empr.id_empresa IN (".Yii::$app->user->identity->id_empresa.")
			    -- WHERE usu.activate = 1
			    -- SE INCLUYE USUARIO ADMON SISTEMA
			    UNION 
			    SELECT 1
			)
			ORDER BY 1,4
		"; // exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		// echo "<pre>";print_r($result);die;
		$array_activos = [];
		foreach ($result as $key => $value) {
			$array_activos[$value['id_tipo_activo']][$value['nombre']][$value['id_activo']] = $value['nombre_activo'];
			$array_activos[$value['id_tipo_activo']]['nombre'] = $value['nombre'];
		}
		return $array_activos;
    }

    /**
    ** Consulta de vehiculos con su respectivo tipo de activo
	** Se usa en lista que funciona con ajax
    **/
    public function gruposVehiculosEmpresa($clas, $id_activo=null, $id_estado=null){
    	$cond_activo ='';
    	if($id_activo){
    		$cond_activo = " id_activo IN ($id_activo) AND ";
    	}
		
		$cond_estado = ' activo.activate IN (1) AND ';
	    if($id_estado){
    		$cond_estado = " activo.activate IN ($id_estado) AND ";
    	}
 
    	$query = "
			SELECT 
				tipo_activo.id_tipo_activo,
				tipo_activo.nombre,
				activo.id_activo,
	      		CASE WHEN activo.placa IS NULL OR activo.placa = '' THEN upper(activo.nombre)
	      		ELSE concat(upper(activo.codigo),' - ',upper(activo.placa),' - ',activo.nombre) END AS nombre_activo
			FROM activo
			INNER JOIN tipo_activo ON activo.id_tipo_activo = tipo_activo.id_tipo_activo AND tipo_activo.activate = 1 AND tipo_activo.clasificacion = '$clas'
			WHERE $cond_activo $cond_estado activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." 
			AND activo.usuario_id IN (
			    SELECT
			        usu.id
			    FROM usuario AS usu
			    INNER JOIN usuario_empleado AS usu_emp ON usu.id = usu_emp.id
			    INNER JOIN empleado AS emp ON emp.id_empleado = usu_emp.id_empleado AND emp.activate = 1
			    INNER JOIN empleado_cargo AS emp_car ON emp_car.id_empleado = emp.id_empleado
			    INNER JOIN cargo AS car ON car.id_cargo = emp_car.id_cargo AND car.activate = 1
			    INNER JOIN area AS are ON are.id_area = car.id_area AND are.activate = 1
			    INNER JOIN sucursal AS suc ON suc.id_sucursal = are.id_sucursal AND suc.activate = 1
			    -- INNER JOIN ciudad AS ciu ON ciu.id_ciudad = suc.id_ciudad AND ciu.activate = 1
				INNER JOIN localidad AS loc ON loc.id_localidad = suc.id_localidad AND loc.activate = 1
				INNER JOIN ciudad AS ciu ON ciu.id_ciudad = loc.id_ciudad AND ciu.activate = 1
			    INNER JOIN empresa AS empr ON empr.id_empresa = suc.id_empresa AND emp.activate = 1
			    		 AND empr.id_empresa IN (".Yii::$app->user->identity->id_empresa.")
			    WHERE usu.activate = 1
			)
			order by 1,4
		"; // exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		// echo "<pre>";print_r($result);die;
		$array_grupo_activos = [];
		$array_activos = [];
		foreach ($result as $key => $value) {
			$array_grupo_activos[$value['id_tipo_activo']] = [
				'id' => $value['id_tipo_activo'],
				'text' => $value['nombre'],
			];
			
			$array_activos[$value['id_tipo_activo']][] = [
				'id' => $value['id_activo'],
				'text' => $value['nombre_activo'],
			];
		}
		// echo "<pre>";print_r($array_grupo_activos);
		// echo "<pre>";print_r($array_activos);

		foreach($array_grupo_activos AS $key => $data){
			$array_grupo_activos[$key]['children'] = $array_activos[$key];
		}
		
		// echo "<pre>";print_r($array_grupo_activos);die;
		return $array_grupo_activos;
    }

    /**
    * Metodo creado en ADMINISTREMOS 1.0
    **/
    public function variablesVehiculosEmpresa($placa=null, $fuente=null, $id_activo=null){
		// $id_activo = 192;
		// $id_activo = 1878;
    	$cond_placa = '';
    	if($placa){
    		$cond_placa = " AND act.placa = '$placa'";
		}
	
		$cond_activo = '';
    	if($id_activo){
    		$cond_activo = " AND act.id_activo = '$id_activo'";
    	}

    	$query = "
			SELECT
				var_con_act.id_activo
				,act.placa
				,act.codigo
				-- ,var_con_act.id_variable_control
				,CASE WHEN val_var_act.id_variable_control IS NOT NULL THEN val_var_act.id_variable_control ELSE var_con_act.id_variable_control END id_variable_control
				-- ,val_var_act.valor_variable
				,CASE WHEN val_var_act.valor_variable IS NOT NULL THEN val_var_act.valor_variable ELSE var_con_act.valor_variable END valor_variable
				,var_con_act.num_variable


				,var_con_act.delta_valor_variable_control


				,CASE WHEN max(val_var_act.fecha_lectura) IS NOT NULL THEN max(val_var_act.fecha_lectura) WHEN act.fecha_inicio_operacion IS NOT NULL THEN act.fecha_inicio_operacion ELSE act.fecha_creacion END AS fecha_inferior
				,CASE WHEN val_var_act.valor_variable IS NOT NULL THEN 'SI' ELSE 'NO' END actualizacion
				, DATEDIFF(CURDATE(), CASE WHEN max(val_var_act.fecha_lectura) IS NOT NULL THEN max(val_var_act.fecha_lectura) WHEN act.fecha_inicio_operacion IS NOT NULL THEN act.fecha_inicio_operacion ELSE act.fecha_creacion END) AS dias_transcurridos
			FROM variable_control_activo AS var_con_act
			INNER JOIN variable_control AS var_con ON var_con.id_variable_control = var_con_act.id_variable_control
			INNER JOIN activo AS act ON var_con_act.id_activo = act.id_activo -- AND act.activate = 1
			INNER JOIN tipo_activo AS tip_act ON act.id_tipo_activo = tip_act.id_tipo_activo AND tip_act.activate = 1 -- AND tip_act.clasificacion = 'EQUIPO'
			LEFT JOIN valor_variable_activo AS val_var_act ON var_con_act.id_activo = val_var_act.id_activo 
			AND var_con_act.id_variable_control = val_var_act.id_variable_control AND val_var_act.activate = 1
			WHERE var_con_act.activate = 1 AND
			act.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
			$cond_placa $cond_activo
			GROUP BY act.id_activo, act.placa, act.codigo, var_con.nombre, var_con_act.id_variable_control, val_var_act.valor_variable	, var_con_act.delta_valor_variable_control
			ORDER BY var_con_act.codigo, act.placa, act.codigo, var_con_act.id_variable_control
		"; // exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_activos = [];
		foreach ($result as $key => $value) {
			$array_activos[$value['id_activo']]['placa'] = !empty($value['codigo'])?$value['codigo']:$value['placa'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['valor_var'] = number_format($value['valor_variable'], 0, '', '');
			$data_ied = (new consultas)->CalculoIncrementoEstimadoDiario($value['id_activo'], $value['id_variable_control']);
			// echo"<pre>";print_r($data_ied); die;

			$array_activos[$value['id_activo']][$value['id_variable_control']]['id_variable'] = $value['id_variable_control'];

			$array_activos[$value['id_activo']][$value['id_variable_control']]['codigo_variable'] = $data_ied[$value['id_activo']][$value['id_variable_control']]['codigo_var'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['nombre_variable'] = $data_ied[$value['id_activo']][$value['id_variable_control']]['nombre_var'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['num_variable'] = $data_ied[$value['id_activo']][$value['id_variable_control']]['num_variable'];
			$ied = round($data_ied[$value['id_activo']][$value['id_variable_control']]['ied'],0);
			$IedMax = $data_ied[$value['id_activo']][$value['id_variable_control']]['IedMax'];

			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedKms'] = $ied;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedmax'] = $IedMax;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['fecha_inferior'] = $value['fecha_inferior'];
			$array_activos[$value['id_activo']]['dias_transcurridos'] = $value['dias_transcurridos'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMin'] = number_format($value['valor_variable'] + 1, 0, '', '');
			$array_activos[$value['id_activo']][$value['id_variable_control']]['delta_valor_variable_control'] = $value['delta_valor_variable_control'];

			// $ied = $ied + 13;
			// echo $ied .'>'. $IedMax;
			// echo"<pre>";print_r($data_ied);
			// validacion para que el incremento calculo no sea mayor al maximo definido en el activo
			// if($ied > $IedMax){
				// $array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMax'] = -1;
			// }else{
				// echo $value['valor_variable'] .'+('. $value['dias_transcurridos'].'*'.$ied.') +'. $ied."<br>";
	
				$interval = date_diff(date_create($value['fecha_inferior']), date_create(date ('Y-m-d')));
				$dif_dias = $interval->format('%R%a');

				$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorProy'] = $dif_dias*$ied+$value['valor_variable'];
				$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMax'] = number_format($value['valor_variable'] + ($value['dias_transcurridos']*$IedMax) + $IedMax, 0, '', '');
				$array_activos[$value['id_activo']][$value['id_variable_control']]['actualizacion'] = $value['actualizacion'];
				$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorActu'] = $value['valor_variable'];
				
			// }
		}
		// echo"<pre>";print_r($array_activos);die;
		return $array_activos;
    }

	/**
	* Calcular incremento estimado diario del activo con base en historico
	* Recibe id_activo
	* @return retorna array con valores ied de las variables de control del activo
	**/
    public function CalculoIncrementoEstimadoDiario($id_activo = null, $id_variable_control = null, $consulta_data_calculos = null){
		// $id_variable_control = 3;

		if($consulta_data_calculos == 'S'){
			$datos_historicos_ied = 10;
		}else{
			$datos_historicos_ied = (isset(Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa])?Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa]:1000000);
		}

    	$query = "
			SELECT 
			    activo.id_activo,
			    variable_control_activo.id_variable_control,
				variable_control.codigo,
				variable_control.nombre,
			    variable_control_activo.valor_max_diario AS ied_max,
			    variable_control_activo.ied_estimado_diario AS ied,
				variable_control_activo.delta_valor_variable_control,
				CASE WHEN id_valor_variable_activo IS NULL THEN 0 ELSE id_valor_variable_activo END AS id_valor_variable_activo,
			    CASE WHEN valor_variable_activo.fecha_lectura IS NOT NULL THEN valor_variable_activo.fecha_lectura
				WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
			    ELSE activo.fecha_creacion END AS fecha_valor_variable,
			    CASE WHEN valor_variable_activo.valor_variable IS NOT NULL THEN valor_variable_activo.valor_variable
			    ELSE variable_control_activo.valor_variable END 
			    AS valor_variable,
				variable_control_activo.num_variable,
				valor_variable_activo.activate
			FROM activo
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.id_variable_control IN ($id_variable_control)
			INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
			LEFT JOIN valor_variable_activo ON variable_control_activo.id_activo = valor_variable_activo.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control
			WHERE activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activo.id_activo IN ($id_activo) -- AND activo.activate = 1
			ORDER BY activo.id_activo, variable_control_activo.num_variable, id_valor_variable_activo DESC
			LIMIT ".$datos_historicos_ied
		; // exit("<pre>".$query);
		$activos = Yii::$app->db->createCommand($query)->queryAll();
		// echo "<pre>->";print_r($activos);
        $array_data = [];
		// Se agrupa registros por variable
		foreach($activos as $key => $value) {
			$array_data[$value['id_activo']][$value['id_variable_control']][] = $value;
		}
		// echo "<pre>->";print_r($array_data);die;

		$array_consulta_data_calculos = [];
		$array_consulta_data_deltas_calculos = [];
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

						$array_consulta_data_deltas_calculos[$value['id_activo']][$value['id_variable_control']][$fecha_anterior] = [
							'Delta Días:' => $dif_dias,
							'Delta variable control' => $dif_kms,
							'IED' => number_format($dif_kms / (($dif_dias > 0)?$dif_dias:1),1),
							'IED Promedio' => null,
							'Máximo IED' => $registro['ied_max'],
						];

						$fecha_anterior = $registro['fecha_valor_variable'];
						// $valor_anterior = number_format($registro['valor_variable'],0);
						$valor_anterior = $registro['valor_variable'];
					}

					$array_consulta_data_calculos[$value['id_activo']][$value['id_variable_control']][$fecha_anterior] = [
						'Fecha Lectura' => $registro['fecha_valor_variable'],
						'Variable Control' => $registro['nombre'],
						'Activo' => $registro['id_activo'],
						'Valor Variable histórica' => $registro['valor_variable'],
						'Delta variable' => $registro['delta_valor_variable_control'],
						'Variable control en el activo' => $registro['valor_variable'] - $registro['delta_valor_variable_control'],
						'Estado' => $registro['activate'],
					];
				}

				$count1 = count($array ?? []);
				if($count1>0){
					if((array_sum($array) / count($array))<1){
						$ied = 1;
					}else{
						$ied = array_sum($array) / count($array);
					}
				}else{
					$ied = $registro['ied'];
				}

				$array_ied[$key_activo][$key_variable] = [
					'codigo_var' => $registro['codigo'],
					'nombre_var' => $registro['nombre'],
					'num_variable' => $registro['num_variable'],
					// 'ied' => (round(array_sum($array) / (count($array)>0?count($array):1),0)) > 0?round(array_sum($array) / (count($array)>0?count($array):1),0):$registro['ied'],
					'ied' => $ied,
					'IedMax' => $registro['ied_max']
				];
			}
		}
		
		if( $consulta_data_calculos == 'S'){
			// echo "<pre>->array_consulta_data_calculos ";print_r($array_consulta_data_calculos[$id_activo][$id_variable_control]);
			// echo "<pre>->array_consulta_data_deltas_calculos ";print_r($array_consulta_data_deltas_calculos[$id_activo][$id_variable_control]);
			$array_data_calculos = [];
			foreach ($array_consulta_data_calculos[$id_activo][$id_variable_control] as $fecha => $filaCalculos) {
				$filaDeltas = $array_consulta_data_deltas_calculos[$id_activo][$id_variable_control][$fecha] ?? [];
				$array_data_calculos[$fecha] = array_merge($filaCalculos, $filaDeltas);
			}
			// echo "<pre>->array_data_calculos ";print_r($array_data_calculos);

			$datos = array_values($array_data_calculos);

			// Orden seguro por fecha
			usort($datos, function ($a, $b) {
				return strtotime($a['Fecha Lectura']) <=> strtotime($b['Fecha Lectura']);
			});

			// Calcular campo IED Promedio
			foreach ($datos as $i => &$fila) {
				$valores = [];
				for ($j = $i; $j >= 0 && count($valores) < 3; $j--) {
					if (isset($datos[$j]['IED'])) {
						$valores[] = $datos[$j]['IED'];
					}
				}
				$fila['IED Promedio'] = count($valores) > 0
					? number_format(array_sum($valores) / count($valores),1)
					: 0;
			}
			unset($fila);
			// echo "<pre>->datos ";print_r($datos);die;
			$array_data[$id_activo][$id_variable_control] = $datos;

			return ['array_data' => $array_data, 'array_ied' => $array_ied];
		}

		return $array_ied;
    }

	/**
	* Calcular incremento estimado diario del activo con base en preliminar
	* Recibe id_activo
	* @return retorna array con valores ied de las variables de control del activo
	**/
    public function CalculoIncrementoEstimadoDiarioPRE($id_activo = null, $id_variable_control = null){
		// $id_variable_control = 2;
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
			LEFT JOIN valor_variable_activo_pre AS valor_variable_activo ON variable_control_activo.id_activo = valor_variable_activo.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control
			WHERE activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activo.id_activo IN ($id_activo) AND activo.activate = 1
			ORDER BY activo.id_activo, variable_control_activo.num_variable, id_valor_variable_activo DESC
			LIMIT ".(isset(Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa])?Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa]:1000000)
		; // exit("<pre>".$query);
		$activos = Yii::$app->db->createCommand($query)->queryAll();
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

				$count = count($array ?? []);
				if($count>0){
					if((array_sum($array) / count($array))<1){
						$ied = 1;
					}else{
						$ied = array_sum($array) / count($array);
					}
				}else{
					$ied = $registro['ied'];
				}

				$array_ied[$key_activo][$key_variable] = [
					'codigo_var' => $registro['codigo'],
					'nombre_var' => $registro['nombre'],
					'num_variable' => $registro['num_variable'],
					// 'ied' => (round(array_sum($array) / (count($array)>0?count($array):1),0)) > 0?round(array_sum($array) / (count($array)>0?count($array):1),0):$registro['ied'],
					'ied' => $ied,
					'IedMax' => $registro['ied_max']
				];
			}
		}

		return $array_ied;
    }

	/**
	* Consultar variable de control y fecha de llegada del activo
	* Recibe id_activo, cod_activo
	* @return retorna valores actuales variables de control de un activo
	**/
	public function valorVariablesActivo($id_activo=null, $cod_activo=NULL){
		$cond_id_activo = "";
    	if($id_activo){
    		$cond_id_activo = " AND activo.id_activo IN ($id_activo)";
    	}

		$cond_cod_activo = "";
    	if($cod_activo){
    		$cond_cod_activo = " AND activo.codigo IN ('$cod_activo')";
    	}
		
    	$query = "
			SELECT 
			    activo.id_activo,
			    variable_control_activo.id_variable_control,
				variable_control.codigo,
			    variable_control_activo.valor_max_diario AS ied_max,
			    CASE WHEN valor_variable_activo.fecha_lectura IS NOT NULL THEN valor_variable_activo.fecha_lectura
				WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
			    ELSE activo.fecha_creacion END 
			    AS fecha_valor_variable,
			    CASE WHEN valor_variable_activo.valor_variable IS NOT NULL THEN valor_variable_activo.valor_variable
			    ELSE variable_control_activo.valor_variable END 
			    AS valor_variable 
			FROM activo
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo
			INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
			LEFT JOIN valor_variable_activo ON variable_control_activo.id_activo = valor_variable_activo.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control
			WHERE activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." $cond_id_activo $cond_cod_activo AND activo.activate = 1
		"; // exit("<pre>".$query);
		return Yii::$app->db->createCommand($query)->queryAll();
	}

	/**
	* Consultar variable de control y fecha de llegada del activo
	* Recibe id_activo, cod_activo
	* @return retorna valores actuales variables de control de un activo
	**/
	public function valorVariablesActivoIDF($id_activo=null, $cod_activo=NULL){
		$cond_id_activo = "";
    	if($id_activo){
    		$cond_id_activo = " AND activo.id_activo IN ($id_activo)";
    	}

		$cond_cod_activo = "";
    	if($cod_activo){
    		$cond_cod_activo = " AND activo.codigo IN ('$cod_activo')";
    	}
		
    	$query = "
			SELECT 
			    activo.id_activo,
			    variable_control_activo.id_variable_control,
				variable_control.codigo,
			    variable_control_activo.valor_max_diario AS ied_max,
			    CASE WHEN valor_variable_activo_idf.fecha_lectura IS NOT NULL THEN valor_variable_activo_idf.fecha_lectura
				WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
			    ELSE activo.fecha_creacion END 
			    AS fecha_valor_variable,
			    CASE WHEN valor_variable_activo_idf.valor_variable IS NOT NULL THEN valor_variable_activo_idf.valor_variable
			    ELSE variable_control_activo.valor_variable END 
			    AS valor_variable 
			FROM activo
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo
			INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
			LEFT JOIN valor_variable_activo_idf ON variable_control_activo.id_activo = valor_variable_activo_idf.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo_idf.id_variable_control
			WHERE activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." $cond_id_activo $cond_cod_activo AND activo.activate = 1
		"; // exit("<pre>".$query);
		return Yii::$app->db->createCommand($query)->queryAll();
	}

	/**
	* Consultar variable de control y fecha de llegada del activo
	* Recibe id_activo, cod_activo
	* @return retorna valores actuales variables de control de un activo
	**/
	public function valorVariablesActivoPRE($id_activo=null, $cod_activo=NULL){
		$cond_id_activo = "";
    	if($id_activo){
    		$cond_id_activo = " AND activo.id_activo IN ($id_activo)";
    	}

		$cond_cod_activo = "";
    	if($cod_activo){
    		$cond_cod_activo = " AND activo.codigo IN ('$cod_activo')";
    	}
		
    	$query = "
			SELECT 
			    activo.id_activo,
			    variable_control_activo.id_variable_control,
				variable_control.codigo,
			    variable_control_activo.valor_max_diario AS ied_max,
			    CASE WHEN valor_variable_activo_pre.fecha_lectura IS NOT NULL THEN valor_variable_activo_pre.fecha_lectura
				WHEN activo.fecha_inicio_operacion IS NOT NULL THEN activo.fecha_inicio_operacion
			    ELSE activo.fecha_creacion END 
			    AS fecha_valor_variable,
			    CASE WHEN valor_variable_activo_pre.valor_variable IS NOT NULL THEN valor_variable_activo_pre.valor_variable
			    ELSE variable_control_activo.valor_variable END 
			    AS valor_variable 
			FROM activo
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo
			INNER JOIN variable_control ON variable_control_activo.id_variable_control = variable_control.id_variable_control 
			LEFT JOIN valor_variable_activo_pre ON variable_control_activo.id_activo = valor_variable_activo_pre.id_activo
			  AND variable_control_activo.id_variable_control = valor_variable_activo_pre.id_variable_control
			WHERE activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." $cond_id_activo $cond_cod_activo AND activo.activate = 1
		"; // exit("<pre>".$query);
		return Yii::$app->db->createCommand($query)->queryAll();
	}

	/**
	* Consultar valores limite que puede tomar la variable historica actualizada
	* Recibe id_activo, id_variable_control
	**/
	public function validarDataEdicionVarCtrl($id_activo, $id_variable_control, $fecha_lectura){
    	$query = "
			SELECT
			  id_activo, id_variable_control, valor_variable, fecha_inferior
			  , DATEDIFF('$fecha_lectura', fecha_inferior) AS dias_transcurridos
			FROM (
			  SELECT
				var_con_act.id_activo
				, CASE WHEN val_var_act.id_variable_control IS NOT NULL THEN val_var_act.id_variable_control ELSE var_con_act.id_variable_control END id_variable_control
				, CASE 
					WHEN 
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					THEN 
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					ELSE
						var_con_act.valor_variable
				  END AS valor_variable
				, CASE
					WHEN '$fecha_lectura' < act.fecha_inicio_operacion THEN '$fecha_lectura'
					WHEN 
						(
							SELECT fecha_lectura FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					THEN 
						(
							SELECT fecha_lectura FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					ELSE
						act.fecha_inicio_operacion
				  END AS fecha_inferior
			  FROM variable_control_activo AS var_con_act
			  INNER JOIN activo AS act ON var_con_act.id_activo = act.id_activo AND act.activate = 1
			  INNER JOIN variable_control AS var_con ON var_con.id_variable_control = var_con_act.id_variable_control
			  LEFT JOIN valor_variable_activo AS val_var_act ON var_con_act.id_activo = val_var_act.id_activo 
			  AND var_con_act.id_variable_control = val_var_act.id_variable_control AND val_var_act.activate = 1
			  WHERE var_con_act.activate = 1 AND
			  act.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
			  AND act.id_activo = $id_activo
			) AS TOTAL
			WHERE id_variable_control = $id_variable_control
		"; // exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_activos = [];
		foreach ($result as $key => $value) {
			$array_activos[$value['id_activo']][$value['id_variable_control']]['valor_var'] = number_format($value['valor_variable'], 0, '', '');
			$data_ied = (new consultas)->CalculoIncrementoEstimadoDiario($value['id_activo'], $value['id_variable_control']);
			// echo"<pre>";print_r($data_ied); // die;

			$array_activos[$value['id_activo']][$value['id_variable_control']]['id_variable'] = $value['id_variable_control'];

			$ied = round($data_ied[$value['id_activo']][$value['id_variable_control']]['ied']);
			$IedMax = $data_ied[$value['id_activo']][$value['id_variable_control']]['IedMax'];

			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedKms'] = $ied;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedmax'] = $IedMax;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['fecha_inferior'] = $value['fecha_inferior'];
			$array_activos[$value['id_activo']]['dias_transcurridos'] = $value['dias_transcurridos'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMin'] = number_format($value['valor_variable'] + 1, 0, '', '');

			$interval = date_diff(date_create($value['fecha_inferior']), date_create($fecha_lectura));
			$dif_dias = $interval->format('%R%a');

			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorProy'] = $dif_dias*$ied+$value['valor_variable'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMax'] = number_format($value['valor_variable'] + ($value['dias_transcurridos']*$IedMax) + $IedMax, 0, '', '');
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorActu'] = $value['valor_variable'];
		}
		// echo"<pre>";print_r($array_activos);die;
		return $array_activos;
	}

	/**
	* Consultar valores limite que puede tomar la variable preliminar actualizada
	* Recibe id_activo, id_variable_control
	**/
	public function validarDataEdicionVarCtrlPRE($id_activo, $id_variable_control, $fecha_lectura){
    	$query = "
			SELECT
			  id_activo, id_variable_control, valor_variable, fecha_inferior
			  , DATEDIFF('$fecha_lectura', fecha_inferior) AS dias_transcurridos
			FROM (
			  SELECT
				var_con_act.id_activo
				, CASE WHEN val_var_act.id_variable_control IS NOT NULL THEN val_var_act.id_variable_control ELSE var_con_act.id_variable_control END id_variable_control
				, CASE 
					WHEN 
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					THEN 
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					ELSE
						var_con_act.valor_variable
				  END AS valor_variable
				, CASE
					WHEN '$fecha_lectura' < act.fecha_inicio_operacion THEN '$fecha_lectura'
					WHEN 
						(
							SELECT fecha_lectura FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					THEN 
						(
							SELECT fecha_lectura FROM valor_variable_activo WHERE id_activo = $id_activo and id_variable_control = $id_variable_control and
							CAST(fecha_lectura AS date) < '$fecha_lectura' ORDER BY fecha_lectura DESC LIMIT 1
						)
					ELSE
						act.fecha_inicio_operacion
				  END AS fecha_inferior
			  FROM variable_control_activo AS var_con_act
			  INNER JOIN activo AS act ON var_con_act.id_activo = act.id_activo AND act.activate = 1
			  INNER JOIN variable_control AS var_con ON var_con.id_variable_control = var_con_act.id_variable_control
			  LEFT JOIN valor_variable_activo_pre AS val_var_act ON var_con_act.id_activo = val_var_act.id_activo 
			  AND var_con_act.id_variable_control = val_var_act.id_variable_control AND val_var_act.activate = 1
			  WHERE var_con_act.activate = 1 AND
			  act.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
			  AND act.id_activo = $id_activo
			) AS TOTAL
			WHERE id_variable_control = $id_variable_control
		"; // exit("<pre>".$query);
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_activos = [];
		foreach ($result as $key => $value) {
			$array_activos[$value['id_activo']][$value['id_variable_control']]['valor_var'] = number_format($value['valor_variable'], 0, '', '');
			$data_ied = (new consultas)->CalculoIncrementoEstimadoDiarioPRE($value['id_activo'], $value['id_variable_control']);
			// echo"<pre>";print_r($data_ied); // die;

			$array_activos[$value['id_activo']][$value['id_variable_control']]['id_variable'] = $value['id_variable_control'];

			$ied = round($data_ied[$value['id_activo']][$value['id_variable_control']]['ied'], 0);
			$IedMax = $data_ied[$value['id_activo']][$value['id_variable_control']]['IedMax'];

			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedKms'] = $ied;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['iedmax'] = $IedMax;
			$array_activos[$value['id_activo']][$value['id_variable_control']]['fecha_inferior'] = $value['fecha_inferior'];
			$array_activos[$value['id_activo']]['dias_transcurridos'] = $value['dias_transcurridos'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMin'] = number_format($value['valor_variable'] + 1, 0, '', '');

			$interval = date_diff(date_create($value['fecha_inferior']), date_create($fecha_lectura));
			$dif_dias = $interval->format('%R%a');

			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorProy'] = $dif_dias*$ied+$value['valor_variable'];
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorMax'] = number_format($value['valor_variable'] + ($value['dias_transcurridos']*$IedMax) + $IedMax, 0, '', '');
			$array_activos[$value['id_activo']][$value['id_variable_control']]['ValorActu'] = $value['valor_variable'];
		}
		// echo"<pre>";print_r($array_activos);die;
		return $array_activos;
	}

	/**
	* Consultar garantia de activo por variable de control y fecha de llegada del activo
	* Recibe id_activo
	* Opcional id_variable_control
	**/
    public function garantiaActivo($id_activo = null, $id_variable_control = null){
    	if(!$id_activo){
    		return null;
    	}
		
		$cond_variable_control = '';
		if($id_variable_control){
			$cond_variable_control = "AND variable_control_activo.id_variable_control = $id_variable_control";
		}

		$query = "
			SELECT 
				sistema_medida.nombre,
				CASE WHEN valor_variable_activo.valor_variable THEN valor_variable_activo.valor_variable ELSE variable_control_activo.valor_variable END AS valor_variable,
				parte_marca.valor_garantia,
				CASE WHEN  
				  CASE WHEN valor_variable_activo.valor_variable THEN valor_variable_activo.valor_variable ELSE variable_control_activo.valor_variable END < parte_marca.valor_garantia
				THEN 'SI'
				ELSE 'NO'
				END
				AS garantia
			FROM activo 
			INNER JOIN variable_control_activo ON variable_control_activo.id_activo = activo.id_activo
			INNER JOIN variable_control ON variable_control.id_variable_control = variable_control_activo.id_variable_control
			INNER JOIN sistema_medida ON variable_control.id_sistema_medida = sistema_medida.id_sistema_medida    
			LEFT JOIN valor_variable_activo ON activo.id_activo = valor_variable_activo.id_activo 
				AND variable_control_activo.id_variable_control = valor_variable_activo.id_variable_control AND valor_variable_activo.activate = 1
			LEFT JOIN parte_marca on parte_marca.id_parte_marca = activo.id_parte_marca AND  parte_marca.unidad_medida_garantia = variable_control.id_sistema_medida
			WHERE activo.id_activo = $id_activo $cond_variable_control
		";

		return Yii::$app->db->createCommand($query)->queryAll();
	}

	/*
	* Consultar indicadores pesv para registrar información
	*/
	public function indicadores_pesv(){
		$query_periodos = "
			SELECT
				CONCAT(
				  extract(year from (SELECT CAST(fecha_inicio AS DATE) FROM version_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH), '-',
				  CASE WHEN CAST(extract(month from (SELECT CAST(fecha_inicio AS DATE) FROM version_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH) AS INTEGER) < 10 THEN CONCAT('0', extract(month from (SELECT CAST(fecha_inicio AS DATE) FROM version_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH)) ELSE extract(month from (SELECT CAST(fecha_inicio AS DATE) FROM version_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH) END
				) AS periodo
			FROM seq_0_to_600
		";
		// echo "<pre>";print_r($query_periodos);// die;
		$result = Yii::$app->db->createCommand($query_periodos)->queryAll();
		$array_periodos = [];
		foreach ($result as $key2 => $value2) {
			$interval = date_diff(date_create($value2['periodo'].'-01'), date_create(date('Y-m-d')));
			$dif_dias = $interval->format('%R%a');
			// echo $dif_dias;
			// Si la diferencia entre las fecha es mayor o cero se proyecta ejecuciones
			if($dif_dias >= 0){
				$array_periodos[$value2['periodo']] = [
					'periodo' => $value2['periodo'],
					'planeadas' => 0,
					'ejecutadas' => 0,
				];
			}
		}

		$query = "
			SELECT
			  ind_pesv.*
			  , sistema_medida.nombre AS unidad_medida
			  , version_pesv.fecha_inicio AS fecha_inicio_pesv
			  , resultado_indicador_pesv.id_resultado_indicador_pesv
			  , resultado_indicador_pesv.periodo
			  , resultado_indicador_pesv.planeadas
			  , resultado_indicador_pesv.ejecutadas
			FROM indicador_pesv AS ind_pesv
			INNER JOIN indicador_pesv_perfil ON indicador_pesv_perfil.id_indicador_pesv = ind_pesv.id_indicador_pesv 
			  AND indicador_pesv_perfil.activate=1 -- AND indicador_pesv_perfil.id_perfil= ".Yii::$app->user->identity->id_perfil."
			INNER JOIN version_pesv ON version_pesv.id_version_pesv = ind_pesv.id_version_pesv AND version_pesv.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND version_pesv.activate = 1
			INNER JOIN sistema_medida ON sistema_medida.id_sistema_medida = ind_pesv.unidad_medida
			LEFT JOIN resultado_indicador_pesv ON resultado_indicador_pesv.id_indicador_pesv = ind_pesv.id_indicador_pesv AND resultado_indicador_pesv.activate = 1
				AND CONCAT(resultado_indicador_pesv.periodo,'-1') <= CURRENT_DATE
			WHERE ind_pesv.automatico = 0 AND ind_pesv.id_indicador_pesv > 0 AND ind_pesv.default_system = 1 
				AND ind_pesv.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND ind_pesv.activate = 1
			ORDER BY ind_pesv.nombre
		";
		// echo "<pre>";print_r($query);die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_indicadores = [];$array_periodos_aux = [];
		foreach ($result as $key => $value) {
			// echo "<pre>value : ";print_r($value);
			$array_indicadores[$value['id_indicador_pesv']]['informacion'] = $value;

			$array_indicadores[$value['id_indicador_pesv']]['datos'] =  ( $array_periodos );		
			// $array_indicadores[$value['id_indicador_pesv']]['datos'] =  array_values( $array_periodos );		

			$array_periodos_aux[$value['id_indicador_pesv']][$value['periodo']] = [
				'periodo' => $value['periodo'],
				'planeadas' => $value['planeadas'],
				'ejecutadas' => $value['ejecutadas'],
			];
		}

		// Cargar datos de los periodos guardados en la bd
		foreach ($array_periodos_aux AS $key_ind => $value) {
			foreach($array_periodos_aux[$key_ind] AS $key_p => $val_p){
				$array_indicadores[$key_ind]['datos'][$key_p] = $val_p;
			}
		}

		// Reindexar las posiciones de datos para se que puedan pintar en la vista
		foreach ($array_indicadores AS $key_ind => $value) {
			$array_indicadores[$key_ind]['informacion'] = $value['informacion'];
			$array_indicadores[$key_ind]['datos'] = array_values($value['datos']);
		}

		return $array_indicadores;
	}

	/*
	* Consultar indicadores para mostrar en modulo indicadores
	*/
	public function indicadores($id_indicador_pesv=null, $id_elemento=null){
		$cond_id = '';
		if($id_indicador_pesv)
			$cond_id = 'where info_ind.id_indicador_pesv = '.$id_indicador_pesv;

		if(isset($id_indicador_pesv) && $id_indicador_pesv == '31' && Yii::$app->user->identity->id_version_pesv == '6'){
			$fecha_inicio = "'2017-07-01'";
		}else{
			$fecha_inicio = 'fecha_inicio';
		}

		$id_perfil = Yii::$app->user->identity->id_perfil;
		if(Yii::$app->requestedAction->id == 'indicadoresgeneralesweb'){
			$id_perfil = 1;
		}

		$query = "
			SELECT 
			  info_ind.*,

			  CASE WHEN info_ind.codigo IN (1,22,24,25) THEN  0
			  	   ELSE CASE WHEN res_ind.id_resultado_indicador_pesv IS NOT NULL THEN res_ind.id_resultado_indicador_pesv ELSE 0 END
			  END AS id_resultado_indicador_pesv,

			  CASE WHEN 1 != 1 THEN 0
				WHEN info_ind.codigo = 21 THEN CASE WHEN planeacion.planeadas IS NOT NULL THEN planeacion.planeadas ELSE 0 END
				WHEN info_ind.codigo = 22 THEN CASE WHEN res_ind.planeadas IS NOT NULL THEN res_ind.planeadas ELSE 0 END
				WHEN info_ind.codigo = 24 THEN CASE WHEN accidentalidad.planeadas IS NOT NULL THEN accidentalidad.planeadas ELSE 0 END
				WHEN info_ind.codigo = 28 THEN CASE WHEN mantos.planeadas IS NOT NULL THEN mantos.planeadas ELSE 0 END
				ELSE CASE WHEN res_ind.planeadas IS NOT NULL THEN res_ind.planeadas ELSE 0 END
			  END AS planeadas,

			  CASE 
				WHEN info_ind.codigo = 21 THEN CASE WHEN planeacion.ejecutadas IS NOT NULL THEN planeacion.ejecutadas ELSE 0 END
				WHEN info_ind.codigo = 22 THEN CASE WHEN inspecciones.ejecutadas IS NOT NULL THEN inspecciones.ejecutadas ELSE 0 END
				WHEN info_ind.codigo = 24 THEN CASE WHEN accidentalidad.ejecutadas IS NOT NULL THEN accidentalidad.ejecutadas ELSE 0 END
				WHEN info_ind.codigo = 28 THEN CASE WHEN mantos.ejecutadas IS NOT NULL THEN mantos.ejecutadas ELSE 0 END
				ELSE CASE WHEN res_ind.ejecutadas IS NOT NULL THEN res_ind.ejecutadas ELSE 0 END
			  END AS ejecutadas,

			  CASE 
				WHEN info_ind.codigo = 21 THEN (planeacion.ejecutadas / planeacion.planeadas) * 100
				WHEN info_ind.codigo = 22 THEN (inspecciones.ejecutadas / res_ind.planeadas) *100
				WHEN info_ind.codigo = 23 THEN (res_ind.ejecutadas / res_ind.planeadas) *100
				WHEN info_ind.codigo = 24 THEN CASE WHEN accidentalidad.ejecutadas IS NOT NULL THEN accidentalidad.ejecutadas ELSE 0 END
				WHEN info_ind.codigo = 28 THEN (mantos.ejecutadas / mantos.planeadas) *100
				ELSE CASE WHEN res_ind.ejecutadas IS NOT NULL THEN (res_ind.ejecutadas / res_ind.planeadas) *100 ELSE 0 END
			  END AS porcentaje
			FROM (
			    SELECT periodos.periodo, ind_pesv.*
			    FROM (
			      SELECT
			        CONCAT(
			          extract(year from (select $fecha_inicio from version_pesv where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH), '-',
			          CASE WHEN CAST(extract(month from (select $fecha_inicio from version_pesv where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH) AS INTEGER) < 10 THEN CONCAT('0', extract(month from (select $fecha_inicio from version_pesv where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH)) ELSE extract(month from (select $fecha_inicio from version_pesv where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.") + INTERVAL (seq) MONTH) END
			        ) AS periodo,
			        0 as llave
			      FROM seq_0_to_80
			    ) AS periodos
			    LEFT JOIN (
				    SELECT
						ind_pesv.link, ind_pesv.id_version_pesv, ind_pesv.id_indicador_pesv, ind_pesv.codigo, ind_pesv.nombre, ind_pesv.descripcion, 
						ind_pesv.objetivo, ind_pesv.responsable, ind_pesv.definicion, ind_pesv.unidad_medida, ind_pesv.fuente_informacion,
						ind_pesv.nivel_optimo, ind_pesv.nivel_aceptable, ind_pesv.nivel_insuficiente, ind_pesv.periodo_medicion, ind_pesv.automatico,ind_pesv.tipo,
			        CASE WHEN ind_pesv.codigo IN (4,5) THEN 'N' ELSE 'S' END AS campo_planeacion, 0 AS llave
				    FROM indicador_pesv AS ind_pesv
				    INNER JOIN indicador_pesv_perfil ON indicador_pesv_perfil.id_indicador_pesv = ind_pesv.id_indicador_pesv AND indicador_pesv_perfil.activate=1
            		LEFT JOIN perfil ON perfil.id_perfil = indicador_pesv_perfil.id_perfil AND perfil.activate=1 
				    -- INNER JOIN indicador_pesv_elemento ON indicador_pesv_elemento.id_indicador_pesv = ind_pesv.id_indicador_pesv AND indicador_pesv_elemento.activate=1
					WHERE 
					-- indicador_pesv_elemento.id_elemento = ".$id_elemento." AND 
					ind_pesv.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND ind_pesv.activate = 1 
					AND perfil.id_perfil=".Yii::$app->user->identity->id_perfil." 
			    ) AS ind_pesv ON ind_pesv.llave = periodos.llave
			    ORDER BY ind_pesv.id_indicador_pesv
			) AS info_ind
			LEFT JOIN resultado_indicador_pesv AS res_ind ON res_ind.id_indicador_pesv = info_ind.id_indicador_pesv AND res_ind.activate = 1 
			AND info_ind.periodo = res_ind.periodo
			-- Cumplimiento de las acciones del PESV asociado al cronograma de implementación.
			LEFT JOIN (
			    SELECT 
			    	codigo_indicador, periodo, SUM(planeadas) AS planeadas, SUM(ejecutadas) AS ejecutadas,
			    	CASE WHEN SUM(planeadas) = 0 THEN 
			    		0 
			    	ELSE
			    		((CASE WHEN SUM(ejecutadas) IS NULL THEN 0 ELSE SUM(ejecutadas) END)/SUM(planeadas)) * 100 
			    	END AS porcentaje
			    FROM (
			          SELECT
			            1 AS codigo_indicador,
			            CONCAT(
			              extract(year from fecha_terminacion_inicial), 
			              '-',
			              CASE WHEN CAST(extract(month from fecha_terminacion_inicial) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_terminacion_inicial)) ELSE extract(month from fecha_terminacion_inicial) END
			            ) AS periodo,
			            count(fecha_terminacion_inicial) AS planeadas, 0 AS ejecutadas
			          FROM cronograma_implementacion_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activate = 1
			          GROUP BY 1,2
			    	  union
			          SELECT
			            1 AS codigo_indicador,
			            CONCAT(
			              extract(year from fecha_terminacion), 
			              '-',
			              CASE WHEN CAST(extract(month from fecha_terminacion) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_terminacion)) ELSE extract(month from fecha_terminacion) END
			            ) AS periodo,
			            0 AS planeadas, count(fecha_terminacion) AS ejecutadas
			          FROM cronograma_implementacion_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activate = 1
			          GROUP BY 1,2
			    ) AS A WHERE periodo IS NOT NULL
			    GROUP BY 1,2
			) AS planeacion ON planeacion.periodo = info_ind.periodo AND planeacion.codigo_indicador = info_ind.codigo
			-- Tasa de vehículos inspeccionados (revisiones pre operacionales).
			LEFT JOIN (	
				SELECT 
					22 AS codigo_indicador,
					CONCAT(
					  extract(year from fecha_reporte), 
					  '-',
					  CASE WHEN CAST(extract(month from fecha_reporte) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_reporte)) ELSE extract(month from fecha_reporte) END
					) AS periodo,
				    COUNT(
				    	DISTINCT nro_revision
						-- CONCAT(
						--   extract(year from fecha_reporte), 
						--   '-',
						--   CASE WHEN CAST(extract(month from fecha_reporte) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_reporte)) ELSE extract(month from fecha_reporte) END
						-- ) 
				    ) AS ejecutadas
				FROM alistamiento
				WHERE tipo = 'SYSRP' AND activate = 1 AND id_activo IN (select id_activo FROM activo where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.")
				GROUP BY 1,2
			) AS inspecciones ON inspecciones.periodo = info_ind.periodo AND inspecciones.codigo_indicador = info_ind.codigo
			-- tasa de accidentalidad Vehicular por causa de la infraestructura.
			LEFT JOIN (	
				SELECT 
					24 AS codigo_indicador,
					CONCAT(
					  extract(year from fecha_reporte), 
					  '-',
					  CASE WHEN CAST(extract(month from fecha_reporte) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_reporte)) ELSE extract(month from fecha_reporte) END
					) AS periodo,
				    0 AS planeadas,
					COUNT(
						CONCAT(
						  extract(year from fecha_reporte), 
						  '-',
						  CASE WHEN CAST(extract(month from fecha_reporte) AS INTEGER) < 10 THEN CONCAT('0', extract(month from fecha_reporte)) ELSE extract(month from fecha_reporte) END
						) 
					) AS ejecutadas
				FROM accidentes_incidentes
				WHERE tipo_reporte = 1 /* AND id_causa = ".Yii::$app->params['id_causa_infraestructura']." */ AND activate = 1 AND id_activo IN (select id_activo FROM activo where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv.")
				GROUP BY 1, 2
			) AS accidentalidad ON accidentalidad.periodo = info_ind.periodo AND accidentalidad.codigo_indicador = info_ind.codigo
			-- Cumplimiento en los programas de mantenimiento preventivo de los vehículos.
			LEFT JOIN (
			    SELECT 
					28 AS codigo_indicador,
					CASE WHEN fecha_inicio IS NOT NULL THEN
						CONCAT(extract(year from fecha_inicio),'-',CASE WHEN extract(month from fecha_inicio)>9 THEN extract(month from fecha_inicio) ELSE CONCAT('0',extract(month from fecha_inicio)) END)
					ELSE
						CONCAT(extract(year from fecha_propuesta),'-',CASE WHEN extract(month from fecha_propuesta)>9 THEN extract(month from fecha_propuesta) ELSE CONCAT('0',extract(month from fecha_propuesta)) END)
					END AS periodo,
					count(tarea.id_tarea) AS planeadas,
					ejecucion.ejecutadas
			    FROM tarea
				INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica AND tarea_politica.id_politica IN (1,2)
			    left join (
			        select 
			          periodo,
			          count(id_tarea) As ejecutadas
			        from (
			            SELECT 
			            distinct
			              CONCAT(extract(year from tarea.fecha_fin),'-',CASE WHEN extract(month from tarea.fecha_fin)>9 THEN extract(month from tarea.fecha_fin) ELSE CONCAT('0',extract(month from tarea.fecha_fin)) END) AS periodo,
			              tarea.id_tarea
			            from tarea 
			            INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
						INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica AND tarea_politica.id_politica IN (1,2)
			            where id_activo IN (select id_activo FROM activo where id_version_pesv =  ".Yii::$app->user->identity->id_version_pesv." AND activate = 1) AND tarea.id_plan_trabajo IS NOT NULL
			        ) AS ejecucion0
			        GROUP BY 1
			    -- ) AS ejecucion ON ejecucion.periodo = CONCAT(extract(year from fecha_propuesta),'-',CASE WHEN extract(month from fecha_propuesta)>9 THEN extract(month from fecha_propuesta) ELSE CONCAT('0',extract(month from fecha_propuesta)) END)
			    ) AS ejecucion ON ejecucion.periodo = 
				CASE WHEN fecha_inicio IS NOT NULL THEN
					CONCAT(extract(year from fecha_inicio),'-',CASE WHEN extract(month from fecha_inicio)>9 THEN extract(month from fecha_inicio) ELSE CONCAT('0',extract(month from fecha_inicio)) END)
				ELSE
					CONCAT(extract(year from fecha_propuesta),'-',CASE WHEN extract(month from fecha_propuesta)>9 THEN extract(month from fecha_propuesta) ELSE CONCAT('0',extract(month from fecha_propuesta)) END)
				END
			    WHERE id_activo IN (select id_activo FROM activo where id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activate = 1)
			    AND tarea.id_solicitud_trabajo IS NOT NULL
				AND tarea.id_plan_trabajo IS NOT NULL
			    GROUP BY 2
			) AS mantos ON mantos.periodo = info_ind.periodo AND mantos.codigo_indicador = info_ind.codigo
			$cond_id
			ORDER BY 4,1
		";
		// echo "<pre>";print_r($query);die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_indicadores = null;
		$campos_descartados = array('planeadas', 'ejecutadas', 'periodo', 'porcentaje');
		$array_periodos = array();$trimestre = 1;
		$indicador = null;
		foreach ($result as $key => $value) {
			if(empty($indicador) || $indicador != $value['id_indicador_pesv']){
				$array_periodos = array();
				$trimestre = 1;
				$indicador = $value['id_indicador_pesv'];
			}

			//recorre campos del indicador por periodo
			foreach($value as $campo => $valor){
				if(!in_array($campo, $campos_descartados)){
					$array_indicadores[$value['id_indicador_pesv']][$campo] = $valor;
				}else{
					$array_indicadores[$value['id_indicador_pesv']][$campo][$value['periodo']]['id_resultado_indicador_pesv'] = $value['id_resultado_indicador_pesv'];
					$array_indicadores[$value['id_indicador_pesv']][$campo][$value['periodo']]['planeadas'] = $value['planeadas'];
					$array_indicadores[$value['id_indicador_pesv']][$campo][$value['periodo']]['ejecutadas'] = $value['ejecutadas'];
					$array_indicadores[$value['id_indicador_pesv']][$campo][$value['periodo']]['porcentaje'] = number_format($value['porcentaje'],0);

					//Cargar cada tercer periodo
					$array_periodos[$value['periodo']] = $value['periodo'];

					$count = count($array_periodos ?? []);
					if($count > 3){
						$trimestre++;
						if($trimestre == 5)$trimestre = 1;
						$array_periodos = array();
					}
					$array_indicadores[$value['id_indicador_pesv']][$campo][$value['periodo']]['trimestre'] = $trimestre;
				}
			}

			unset($array_indicadores[$value['id_indicador_pesv']]['planeadas']);
			unset($array_indicadores[$value['id_indicador_pesv']]['ejecutadas']);
			unset($array_indicadores[$value['id_indicador_pesv']]['porcentaje']);
		}
		// echo"<pre>";print_r($array_indicadores);die;
		return $array_indicadores;
	}

	// Se busca todos hijos apartir de un nodo seleccionado en el arbol de ubicaciones indicadores
	public function taxonomiaUbicacionesIndicadores($id_ubicacion_padre = null){
		$cond = null;
		if($id_ubicacion_padre){
			$cond = "WHERE id_arbol_ubicacion_indicador IN ($id_ubicacion_padre)";
		}

        $select = "
			WITH RECURSIVE descendientes AS (
				-- CTE base: Selecciona el nodo raíz (padre inicial)
				SELECT 
					id_arbol_ubicacion_indicador, 
					nombre, 
					descripcion, 
					arbol_ubicacion_indicador_padre_id
				FROM 
					arbol_ubicacion_indicador
				$cond

				UNION ALL

				-- CTE recursiva: Busca los hijos de los nodos seleccionados
				SELECT 
					t.id_arbol_ubicacion_indicador, 
					t.nombre, 
					t.descripcion, 
					t.arbol_ubicacion_indicador_padre_id
				FROM 
					arbol_ubicacion_indicador t
				INNER JOIN 
					descendientes d 
					ON t.arbol_ubicacion_indicador_padre_id = d.id_arbol_ubicacion_indicador
			)
			SELECT DISTINCT
				id_arbol_ubicacion_indicador, 
				nombre, 
				descripcion,
				arbol_ubicacion_indicador_padre_id
			FROM 
				descendientes
		";
		// exit("<pre>".$select);
        return $result = Yii::$app->db->createCommand($select)->queryAll();
	}

	// Se consulta nodos para crear arbol ubicaciones indicadores
    public function estructuraArbolUbicacionIndicadores($id_nodo_padre=null){
		$cond = null;
		if($id_nodo_padre){
			$cond = "WHERE id_arbol_ubicacion_indicador = $id_nodo_padre";  // Cambia este ID al del nodo raíz que deseas incluir
		}

        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree
        $select = "
			WITH RECURSIVE arbol_cte AS (
				SELECT 
					id_arbol_ubicacion_indicador, 
					nombre,
					arbol_ubicacion_indicador_padre_id,
					activate,
					default_system
				FROM 
					arbol_ubicacion_indicador
				$cond

				UNION ALL

				SELECT 
					t.id_arbol_ubicacion_indicador, 
					t.nombre,
					t.arbol_ubicacion_indicador_padre_id,
					t.activate,
					t.default_system
				FROM 
					arbol_ubicacion_indicador t
				INNER JOIN 
					arbol_cte a ON t.arbol_ubicacion_indicador_padre_id = a.id_arbol_ubicacion_indicador        
			)
			SELECT
			  id_arbol_ubicacion_indicador  AS id,
			  upper(nombre) AS nombre,
			  CASE WHEN arbol_ubicacion_indicador_padre_id <> 0 THEN arbol_ubicacion_indicador_padre_id 
			  ELSE -1 END AS elemento_padre_id,
			  activate,
			  default_system,
			  (select count(*) from arbol_ubicacion_indicador AS aui where arbol_ubicacion_indicador_padre_id = aui.id_arbol_ubicacion_indicador) as nro_hijos,
			  '".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['normaiso']."' AS icon
			FROM arbol_cte

			UNION

			SELECT 
				-1 AS id,
				'INDICADORES' AS nombre,
				NULL elemento_padre_id,
				1 AS activate,
				1 AS default_system,
				1 AS nro_hijos,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['normaiso']."' AS icon  
			ORDER BY elemento_padre_id, id;
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
			$indicador = IndicadorPesv::find()
				->where('id_elemento=:id_elemento /*AND activate=:activate*/',[':id_elemento' => $value['id']/*, ':activate' => 1*/])
			->all();
			$cad_indicadores = null;
			$cantAsoc = 0;
			foreach($indicador AS $dIndicador){
				$nomEstado = $dIndicador->activate==1?'Activo':'Inactivo';
				$cad_indicadores.= "<p class='text-left'><span class='glyphicon glyphicon-stats text-default' aria-hidden='true'></span> $dIndicador->nombre <u><em>$nomEstado</em></u></p>";
				$cantAsoc++;
			}

            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['a_attr'] = [
				"ondblclick" => "cargarFormulario()",
				"data-toggle"=>"tooltip",
				"data-placement"=>"rigth",
				"data-html"=>"true",
				"data-original-title"=>$cad_indicadores?"<label class='text-left'>Indicador asociado:<br/> $cad_indicadores</label>":"<label class='text-left'>Indicador asociado:<br/> Ninguno</label>",
				"data-cantAsoc" => $cantAsoc,
			];
			$sub_data['activate'] = $value['activate'];
			$sub_data['default_system'] = $value['default_system'];

			if($value['activate'] == 0){
				$sub_data['a_attr']["style"] = "background-color: #840002; color:#ffffff";
				$sub_data['a_attr']["permitido"] = "0";
			}

			// if($value['nro_hijos'] > 0){
				// $sub_data['a_attr']["style"] = "background-color: #cccccc; color:#000000";
				// $sub_data['a_attr']["permitido"] = "0";
			// }

			// if($value['nro_hijos'] == 0 && $value['activate'] > 0)
				// $sub_data['state'] = ['disabled' => false];
			// else
				// $sub_data['state'] = ['disabled' => true];

            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}
        return $data;
    }

	public function lista_tareas($id_activo=null){
		if(empty($id_activo))
			$id_activo = 0;

	    $query = (new Query())
        ->select([
			'id_tarea_politica' => 'tar_pol.id_tarea_politica',
			'id_tarea_teorica' => 'tar_teo.id_tarea_teorica',
			'accion' => "acc.nombre",
			'parte' => "par.nombre",
			'complemento' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
			'id_estructura_arbol' => "tar_teo.id_estructura_arbol",
			'padre' => 'padre.nombre',
        ])
        ->from('tarea_politica AS tar_pol')
	    ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND tar_teo.activate = 1')
		->join('LEFT JOIN', 'estructura_arbol AS est_arb', 'est_arb.id_estructura_arbol = tar_teo.id_estructura_arbol')
		->join('LEFT JOIN', 'estructura_arbol AS padre', 'est_arb.estructura_arbol_padre_id = padre.id_estructura_arbol')
		->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion AND acc.activate = 1')
		->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte AND par.activate = 1')
		->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
        ->andFilterWhere(['=', 'tar_pol.activate', 1])
        ->orderBy('acc.nombre, par.nombre');
		return $provider = $query->all();
	}

	/**
	* Consultar informacion tareas teoricas
	**/
	public function busqueda_tareasxnombre($nombre=null, $clasificacion=null){
		// Muestra todas las tareas sin importar su estado
		$query = "
			SELECT 
				tar_pol.id_tarea_politica AS id_tarea_politica, 
				tar_teo.id_tarea_teorica AS id_tarea_teorica, 
				UPPER(CONCAT(acc.nombre,' ',(CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) AS nombre,
				par.referencia_inteligente,
				upper(replace(est_arb.taxonomia,'| ','/ ')) AS taxonomia
			FROM tarea_politica AS tar_pol
			INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica -- AND tar_teo.activate = 1 
			INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion AND acc.activate = 1 
			LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte AND par.activate = 1 
			LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento
			LEFT JOIN estructura_arbol AS est_arb ON est_arb.id_estructura_arbol = tar_teo.id_estructura_arbol AND est_arb.activate=1
			WHERE id_clasificacion = $clasificacion AND CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END))) LIKE '%".$nombre."%' 
			ORDER BY 3; 
		";
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_data = [];
		foreach ($result as $key => $value) {
			$taxonomia = implode('/ ', array_reverse(explode('/ ', $value['taxonomia'])));

			$array_data[$value['id_tarea_politica']] = [
				'id_tarea_politica' => $value['id_tarea_politica'],
				'id_tarea_teorica' => $value['id_tarea_teorica'],
				'nombre' => $value['nombre'].' - '.$value['referencia_inteligente'],
				'taxonomia' => $taxonomia
			];	
		}
		return $array_data;
	}

	/**
	* Consultar informacion tareas plan de manto a ejecutar
	**/
	public function plan_mantenimiento($fuente = null, $act = null, $variable_control=null, $fecha_fin = null, $id_area = null){
		if(!$fuente || !$act || !$variable_control)
			return [];

		if($variable_control == '%')
			$cond_variable_control = "";
		else
			$cond_variable_control = "AND var_con.id_variable_control = $variable_control";
			

		if($act == '%'){
			if($id_area == Yii::$app->params['id_area_gestion_rrhh'])
				$cond_act = " AND act.id_tipo_activo = 0";
			else
				$cond_act = " AND act.id_tipo_activo > 0";

			$cond_pla_tra = "";
		}else{
			$cond_act = " AND act.id_activo = $act";
			$cond_pla_tra = "pla_tra.id_activo = $act AND ";
		}

		$query = "
			SELECT 
				pla_tra.id_plan_trabajo,
				tar_pol.id_tarea_teorica,
				pla_tra.id_tarea_politica,
				pol.nombre AS politica,
				tip_pol.nombre AS tipo_politica,
				tar_teo.agrupacion_tarea,
				act.id_activo AS id_activo,
				act.codigo AS activo,
				act.nombre AS nom_activo,
				act.fecha_inicio_operacion,
				par.nombre AS parte,
				CONCAT(TRIM(acc.nombre),' ', (CASE WHEN tar_teo.id_parte IS NOT NULL THEN TRIM(par.nombre) ELSE TRIM(com.nombre) END)) AS tarea,
				-- pla_tra.valor_variable AS valor_variable_prox_ejecucion,
				CASE WHEN generado.max_valor_variable_generado > 0 THEN (generado.max_valor_variable_generado+fre.valor) ELSE pla_tra.valor_variable END AS valor_variable_prox_ejecucion, -- Si ya gerenaciion del plan
				fre.nombre AS frecuencia,
				fre.valor AS valor_frecuencia,
				var_con_act.ied_estimado_diario,
				generado.max_valor_variable_generado, -- El valor max de la variable generado
				var_con.id_variable_control,
				var_con.nombre AS nom_variable_control,
				tar_teo.tiempo_ejecucion,
				car.nombre AS cargo,
				-- Cambio realizado el dia 2025-09-12 por instrucción del ing. Arnaldo en prueba de actualizacion planto
				-- -- (CASE WHEN count(val_var_act.valor_variable) = 0 THEN var_con_act.valor_variable ELSE max(val_var_act.valor_variable) END) AS ultimo_valor_variable,
				-- -- (CASE WHEN count(val_var_act.valor_variable) = 0 THEN act.fecha_inicio_operacion ELSE max(val_var_act.fecha_lectura) END) AS ultima_fecha_variable
				-- generado.max_valor_variable_generado AS ultimo_valor_variable,
				-- generado.max_fecha_variable_generado AS ultima_fecha_variable,
				-- Cambio realizado el dia 2025-11-28 por instrucción del ing. Se toma en cuenta cuando no hay una primer generación del plan
				 (
					CASE 
						WHEN generado.max_valor_variable_generado IS NOT NULL THEN generado.max_valor_variable_generado
						WHEN max(val_var_act.valor_variable) THEN max(val_var_act.valor_variable)
						ELSE var_con_act.valor_variable
					 END
				 ) AS ultimo_valor_variable,
				 (
					CASE 
						WHEN generado.max_fecha_variable_generado IS NOT NULL THEN generado.max_fecha_variable_generado
						WHEN max(val_var_act.fecha_lectura) THEN max(val_var_act.fecha_lectura)
						ELSE act.fecha_inicio_operacion
					 END
				 ) AS ultima_fecha_variable,

				(CASE WHEN count(val_var_act.valor_variable) = 0 THEN act.fecha_inicio_operacion ELSE generado.max_fecha_propuesta END) AS fecha_min_generacion
			FROM plan_trabajo AS pla_tra
			INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = pla_tra.id_tarea_politica
			INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica= tar_pol.id_tarea_teorica
			INNER JOIN accion AS acc ON tar_teo.id_accion = acc.id_accion
			LEFT JOIN parte AS par ON tar_teo.id_parte = par.id_parte
			LEFT JOIN complemento AS com ON tar_teo.id_complemento = com.id_complemento
			LEFT JOIN tarea_teorica_cargo AS tar_teo_car ON tar_teo_car.id_tarea_teorica = tar_teo.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1
			LEFT JOIN cargo AS car ON car.id_cargo = tar_teo_car.id_cargo
			INNER JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol.id_tarea_politica = tar_pol_fre.id_tarea_politica
				AND tar_pol_fre.activate = 1
			INNER JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
			LEFT JOIN tipo_politica AS tip_pol ON tar_pol.id_tipo_politica = tip_pol.id_tipo_politica
			-- OBTENER ULTIMA DE FECHA DE PLAN TAREA GENERADA
			LEFT JOIN (
				SELECT 
					plan_trabajo.id_tarea_politica, 
					plan_trabajo.id_activo, 
					-- max(plan_trabajo.fecha_inicio) AS max_fecha_variable_generado,
					max(tarea.fecha_inicio) AS max_fecha_variable_generado,
					max(valor_var_actual) AS max_valor_variable_generado,
					max(fecha_propuesta) AS max_fecha_propuesta
				FROM tarea
				INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado NOT IN (".Yii::$app->params['estado_anulada'].") AND tarea_estado.activate = 1
				INNER JOIN plan_trabajo ON plan_trabajo.id_plan_trabajo = tarea.id_plan_trabajo
					-- AND plan_trabajo.activate = 1
					AND plan_trabajo.id_tarea_politica = tarea.id_tarea_politica
				GROUP BY 1, 2
			) AS generado ON generado.id_tarea_politica = pla_tra.id_tarea_politica AND generado.id_activo = pla_tra.id_activo
			INNER JOIN activo AS act ON act.id_activo = pla_tra.id_activo
				$cond_act
			INNER JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
			INNER JOIN variable_control AS var_con ON var_con.id_sistema_medida = fre.id_sistema_medida
				AND fre.id_variable_control = var_con.id_variable_control
				AND var_con.activate = 1 $cond_variable_control
			INNER JOIN variable_control_activo AS var_con_act ON var_con_act.id_variable_control = var_con.id_variable_control
				AND var_con_act.id_activo = act.id_activo AND var_con_act.activate = 1
			INNER JOIN valor_variable_activo AS val_var_act ON val_var_act.id_activo = act.id_activo 
				AND val_var_act.id_variable_control = var_con.id_variable_control AND val_var_act.activate = 1 -- AND generado.fecha_generada IS NULL
			WHERE $cond_pla_tra pla_tra.valor_variable > 0 AND pla_tra.activate = 1
			GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17
		"; // echo"<pre>";print_r($query); // die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_data = [];
		foreach ($result as $key => $value) {
			$array_data[$key]['id_plan_trabajo'] = $value['id_plan_trabajo'];
			$array_data[$key]['id_tarea_teorica'] = $value['id_tarea_teorica'];
			$array_data[$key]['id_tarea_politica'] = $value['id_tarea_politica'];
			$array_data[$key]['política_mantenimiento'] = $value['politica'];
			$array_data[$key]['id_activo'] = $value['id_activo'];
			$array_data[$key]['activo'] = $value['activo'];
			$array_data[$key]['nom_activo'] = $value['nom_activo'];
			$array_data[$key]['parte'] = $value['parte'];
			$array_data[$key]['tarea'] = $value['tarea'];
			
			$array_data[$key]['id_variable_control'] = $value['id_variable_control'];
			$array_data[$key]['variable_control'] = $value['nom_variable_control'];
			
			$array_data[$key]['tiempo_ejecucion'] = $value['tiempo_ejecucion'];
			$array_data[$key]['cargo'] = $value['cargo'];
			$array_data[$key]['tipo_politica'] = $value['tipo_politica'];
			$array_data[$key]['frecuencia'] = $value['frecuencia'];
			$array_data[$key]['valor_frecuencia'] = $value['valor_frecuencia'];
			$array_data[$key]['agrupacion_tarea'] = $value['agrupacion_tarea'];
			$array_data[$key]['vlr_actual_var'] = $value['valor_variable'];
			$array_data[$key]['ultimo_valor_variable'] = $value['ultimo_valor_variable'];
			$array_data[$key]['max_valor_variable_generado'] = $value['max_valor_variable_generado'];
	
			// Se calcula ied desde las con las actualizaciones de variable. Si no hay info se toma el valor dado en el activo.
			// echo "<pre>"; print_r($this->CalculoIncrementoEstimadoDiario($value['id_activo'], $value['id_variable_control']));die;
			$ied = $this->CalculoIncrementoEstimadoDiario($value['id_activo'], $value['id_variable_control'])[$value['id_activo']][$value['id_variable_control']]['ied'];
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
			$fecha_min_generacion =  date("Y-m-d", strtotime($value['fecha_min_generacion']."+ $dias days"));
			$datetime1 = date_create($fecha_fin);
			$datetime2 = date_create($fecha_min_generacion);
			$interval = date_diff($datetime2, $datetime1);
			$dif_dias = $interval->format('%R%a');
			if($dif_dias < 0 && $fuente == 'generar'){
				unset($array_data[$key]);
			}
		}
		// echo "<pre>";print_r($array_data); // die;
	
		$array_data = array_values($array_data);
		return $array_data;
	}

	/**
	* Consultar informacion plan de manto de todos los activos
	**/
	public function descarga_plan_mantenimiento_activos(){
		$tabla = "SHOW TABLES LIKE 'plan_mantenimiento';";
		$existe_tabla1 = Yii::$app->db->createCommand($tabla)->queryAll();
		// echo "<pre>data = ";print_r($existe_tabla);
		$array_planes_manto['tareas_sin_hijas'] = [];
		if($existe_tabla1){
			$query = "SELECT * FROM plan_mantenimiento"; 
			// echo"<pre>";print_r($query);  die;
			$array_planes_manto['tareas_sin_hijas'] = Yii::$app->db->createCommand($query)->queryAll();
		}

		$tabla = "SHOW TABLES LIKE 'plan_mantenimiento_tareas_hijas';";
		$existe_tabla2 = Yii::$app->db->createCommand($tabla)->queryAll();
		// echo "<pre>data = ";print_r($existe_tabla);die;
		$array_planes_manto['tareas_con_hijas'] = [];
		if($existe_tabla2){
			$query = "SELECT * FROM plan_mantenimiento_tareas_hijas"; 
			// echo"<pre>";print_r($query);  die;
			$array_planes_manto['tareas_con_hijas'] = Yii::$app->db->createCommand($query)->queryAll();
		}

		return $array_planes_manto;
	}

    /**
     * Consultar cronograma de mantenimiento generado
    */
	public function cronograma_preventivo($act, $fecha_inicial=null, $fecha_final=null, $id_area=null){
		$plan_id_activo = '';
		$activo_id_activo = '';
		if($act != '%'){
			$plan_id_activo = "AND plan_trabajo.id_activo = $act";
			$activo_id_activo = "AND activo.id_activo = $act";
		}else{
			if($id_area == Yii::$app->params['id_area_gestion_rrhh'])
				$activo_id_activo = " AND activo.id_tipo_activo = 0";
			else
				$activo_id_activo = " AND activo.id_tipo_activo > 0";
		}

		$query = "
			SELECT distinct 
				politica.nombre AS politica,
				plan_trabajo.nombre AS tarea,
				frecuencia.nombre AS frecuencia,
				upper(activo.codigo) AS codigo_activo,
				upper(activo.nombre) AS nombre_activo,
				upper(activo.placa) AS placa,
				tarea.fecha_propuesta,
				CASE WHEN tarea.fecha_inicio THEN tarea.fecha_inicio ELSE tarea.valor_var_propuesto END AS fecha_inicio,
				tarea.fecha_fin,
				tarea.id_orden_trabajo,
				CASE 
					WHEN tarea.id_tarea IS NULL THEN 'PLAN NO GENERADO'
					WHEN tarea_estado.id_estado = ".Yii::$app->params['estado_cierre']." THEN 'EJECUTADA'
					ELSE 'PENDIENTE'
				END AS status
			FROM plan_trabajo
			INNER JOIN activo ON plan_trabajo.id_activo = activo.id_activo AND activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." $activo_id_activo
			INNER JOIN tarea_politica ON plan_trabajo.id_tarea_politica = tarea_politica.id_tarea_politica
			INNER JOIN politica ON politica.id_politica = tarea_politica.id_politica
			INNER JOIN tarea_politica_frecuencia ON tarea_politica.id_tarea_politica = tarea_politica_frecuencia.id_tarea_politica AND tarea_politica_frecuencia.activate = 1
			INNER JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
			LEFT JOIN tarea on tarea_politica.id_tarea_politica = tarea.id_tarea_politica and plan_trabajo.id_plan_trabajo = tarea.id_plan_trabajo
			INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado <> ".Yii::$app->params['estado_anulada']."
			LEFT JOIN orden_trabajo ON orden_trabajo.id_orden_trabajo = tarea.id_orden_trabajo
			WHERE plan_trabajo.valor_variable > 0 AND plan_trabajo.id_tarea_politica is not null ".$plan_id_activo ."
			AND tarea.fecha_propuesta between '$fecha_inicial' AND '$fecha_final'
			ORDER BY upper(activo.placa), tarea.fecha_inicio, status
		"; // echo"<pre>";print_r($query);die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		if(!$result){
			$array_data[0]['politica'] = 'Sin registros';
			$array_data[0]['tarea'] = '';
			$array_data[0]['frecuencia'] = '';
			$array_data[0]['codigo_activo'] = '';
			$array_data[0]['nombre_activo'] = '';
			$array_data[0]['placa'] = '';
			$array_data[0]['fecha_propuesta'] = '';
			$array_data[0]['fecha_inicio'] = '';
			$array_data[0]['fecha_fin'] = '';
			$array_data[0]['id_orden_trabajo'] = '';
			$array_data[0]['estado'] = '';
		}

		$i=0;
		foreach ($result as $key => $value) {
			$array_data[$i]['politica'] = $value['politica'];
			$array_data[$i]['tarea'] = $value['tarea'];
			$array_data[$i]['frecuencia'] = $value['frecuencia'];
			$array_data[$i]['codigo_activo'] = $value['codigo_activo'];
			$array_data[$i]['nombre_activo'] = $value['nombre_activo'];
			$array_data[$i]['placa'] = $value['placa'];
			$array_data[$i]['fecha_propuesta'] = $value['fecha_propuesta'];
			$array_data[$i]['fecha_inicio'] = $value['fecha_inicio'];
			$array_data[$i]['fecha_fin'] = $value['fecha_fin'];
			$array_data[$i]['id_orden_trabajo'] = $value['id_orden_trabajo'];
			$array_data[$i]['estado'] = $value['status'];
			$i++;
		}

		return $array_data;
	}

	public function tareasHijas($idTarea){
	    $query = (new Query())
	        ->select([
	        	'id_tarea_politica' => 'tar_pol.id_tarea_politica',
	        	'nro_ejecuciones' => 'tar_pol.ejecuciones',
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        ])
	        ->from('tarea_politica AS tar_pol')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND tar_teo.activate = 1')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
	        ->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
	        ->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
	        ->andFilterWhere(['=', 'tar_pol.tarea_politica_padre_id', $idTarea])
	        ->andFilterWhere(['=', 'tar_pol.activate', 1])
	        ->groupBy('tar_teo.complemento');

		return $query->all();
	}

	public function tareasOrden($OrdenTrabajo){
		$query = (new Query())
	        ->select([
	        	'id_tarea_politica' => 'tar_pol.id_tarea_politica',
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        	'nro_ejecuciones' => 'tar_pol.ejecuciones',
	        ])
	        ->from('tarea AS tar')
	        ->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica AND tar_pol.activate = 1')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND tar_teo.activate = 1')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
	        ->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
	        ->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
	        ->andFilterWhere(['=', 'tar.id_orden_trabajo', $OrdenTrabajo])
	        ->andFilterWhere(['=', 'tar.activate', 1])
	        ->groupBy('tar_teo.complemento');
	    return $query->all();
	}

	/**
	* Consulta tareas a partir de un nodo del arbol taxomonico
	* usado en solicitudes
	**/
    public function tareasxtaxonomia($id_estructura_arbol){
		// Obtener nodos hijos del nodo taxonomico activo elegido
		$ids = (new Consultas)->hijosNodo('TAXONOMIA', $id_estructura_arbol);

		// Agregar tareas para partes clonadas
		$clones = EstructuraArbol::find()
			->select('estructura_arbol.id_estructura_arbol')
			->andWhere(['id_estructura_arbol' => $id_estructura_arbol])
			->orWhere(['id_estructura_arbol_clon' => $id_estructura_arbol])
		->All();
		foreach($clones AS $data){
			$ids['ids'].=','.$data->id_estructura_arbol;
		}
		$array = explode(',',$ids['ids']);
		$ids['ids'] = implode(',', array_unique($array));

		$query = "
		/*
			SELECT DISTINCT
				tarea_teorica.id_tarea_teorica, tarea_politica.id_tarea_politica,
				CONCAT(UPPER(TRIM(accion.nombre)),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END))) AS complemento,
				sintoma_tarea_politica.id_sintoma, causa_basica_tarea_politica.id_causa_basica, 
				zona_maquina_tarea_politica.id_zona_maquina, zona_maquina.nombre AS zonamaquina 
				,tarea_teorica.tiempo_ejecucion,
				tarea_teorica_cargo.id_cargo, 
				cargo.nombre AS cargo, 
				TRIM(politica.nombre) AS politica_manto,
				parte.referencia_inteligente,
				estructura_arbol.taxonomia
			FROM tarea_teorica
			INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion AND accion.activate = 1
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol
			LEFT JOIN tarea_politica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
				AND tarea_politica.activate = 1
			LEFT JOIN sintoma_tarea_politica on sintoma_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND sintoma_tarea_politica.activate = 1
			LEFT JOIN causa_inmediata_tarea_politica ON causa_inmediata_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND causa_inmediata_tarea_politica.activate = 1
			LEFT JOIN causa_basica_tarea_politica ON causa_basica_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND causa_basica_tarea_politica.activate = 1
			LEFT JOIN zona_maquina_tarea_politica ON zona_maquina_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND zona_maquina_tarea_politica.activate = 1
			LEFT JOIN zona_maquina ON zona_maquina_tarea_politica.id_zona_maquina = zona_maquina.id_zona_maquina
			LEFT JOIN permiso_trabajo_tarea_politica ON permiso_trabajo_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND permiso_trabajo_tarea_politica.activate = 1
			LEFT JOIN tarea_teorica_cargo ON tarea_teorica_cargo.id_tarea_teorica = tarea_teorica.id_tarea_teorica
			LEFT JOIN cargo ON tarea_teorica_cargo.id_cargo = cargo.id_cargo
			LEFT JOIN politica ON politica.id_politica = tarea_politica.id_politica AND tarea_teorica_cargo.id_cargo IS NOT NULL 
				AND tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']."
			WHERE 
			tarea_teorica.activate = 1 AND tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']." AND
			tarea_teorica.id_estructura_arbol IN (".$ids['ids'].") AND tarea_teorica.activate = 1 AND
			CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN parte.activate = 1 WHEN tarea_teorica.id_complemento IS NOT NULL THEN complemento.activate = 1 END
    	*/
			SELECT DISTINCT
				tarea_teorica.id_tarea_teorica
				, tarea_politica.id_tarea_politica
				, CONCAT(UPPER(TRIM(accion.nombre)),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END))) AS complemento
				, sintoma_tarea_politica.id_sintoma
				, causa_basica_tarea_politica.id_causa_basica
				, zona_maquina_tarea_politica.id_zona_maquina
				, zona_maquina.nombre AS zonamaquina
				, tarea_teorica.tiempo_ejecucion
				, cargo.nombre AS cargo
				, TRIM(politica.nombre) AS politica_manto
				, parte.referencia_inteligente
				, (tarea_teorica.taxonomia)
			FROM (
				SELECT DISTINCT
				  tarea_teorica.id_tarea_teorica
				  , tarea_teorica.id_accion
				  , tarea_teorica.id_parte
				  , tarea_teorica.id_complemento
				  , tarea_teorica.tiempo_ejecucion
				  , tarea_teorica.id_clasificacion
				  , estructura_arbol.taxonomia
				FROM tarea_teorica
				LEFT JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol
				WHERE 
				tarea_teorica.activate = 1 AND tarea_teorica.id_clasificacion = ".Yii::$app->params['id_area_gestion_activos']."
				AND tarea_teorica.id_estructura_arbol IN (".$ids['ids'].") 
				AND tarea_teorica.activate = 1
			) AS tarea_teorica
			LEFT JOIN tarea_politica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
				AND tarea_politica.activate = 1
			INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion AND accion.activate = 1
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			LEFT JOIN sintoma_tarea_politica on sintoma_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND sintoma_tarea_politica.activate = 1
			LEFT JOIN causa_basica_tarea_politica ON causa_basica_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND causa_basica_tarea_politica.activate = 1
			LEFT JOIN zona_maquina_tarea_politica ON zona_maquina_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND zona_maquina_tarea_politica.activate = 1
			LEFT JOIN zona_maquina ON zona_maquina_tarea_politica.id_zona_maquina = zona_maquina.id_zona_maquina
			LEFT JOIN tarea_teorica_cargo ON tarea_teorica_cargo.id_tarea_teorica = tarea_teorica.id_tarea_teorica
				AND tarea_teorica_cargo.activate = 1
			LEFT JOIN cargo ON tarea_teorica_cargo.id_cargo = cargo.id_cargo
			LEFT JOIN politica ON politica.id_politica = tarea_politica.id_politica AND tarea_teorica_cargo.id_cargo IS NOT NULL 
			WHERE CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN parte.activate = 1 WHEN tarea_teorica.id_complemento IS NOT NULL THEN complemento.activate = 1 END
		";
		// Yii::error("tareasxtaxonomia query: ".$query, "error", "application.controller.SuministrosController");
		// echo"<pre>";print_r($query);// die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array = [];$array_sintoma = [];$array_causa_basica = [];$array_zona_maquina = [];$array_cargo = [];
		$zonamaquina = '';
		foreach ($result AS $value) {
			$array[$value['id_tarea_politica']] = [
				'id_tarea_teorica' => $value['id_tarea_teorica'],
				'nombre' => strtoupper($value['complemento']),
				'tiempo_ejecucion' => $value['tiempo_ejecucion'],
				'politica_manto' => $value['politica_manto']?$value['politica_manto']:'',
				'referencia_inteligente' => $value['referencia_inteligente'],
				'taxonomia' => $value['taxonomia'],
			];

			if($value['id_sintoma'])
				$array_sintoma[$value['id_tarea_politica']][$value['id_sintoma']] = $value['id_sintoma'];

			if($value['id_causa_basica'])
				$array_causa_basica[$value['id_tarea_politica']][$value['id_causa_basica']] = $value['id_causa_basica'];
			
			if($value['id_zona_maquina']){
				$array_zona_maquina[$value['id_tarea_politica']][$value['id_zona_maquina']] = $value['id_zona_maquina'];
				$array_nom_zona_maquina[$value['id_tarea_politica']][$value['id_zona_maquina']] = $value['zonamaquina'];
			}
			
			if($value['id_cargo'])
				$array_cargo[$value['id_tarea_politica']][$value['id_cargo']] = $value['cargo'];
		}

		foreach($array AS $id_tarea => $tarea){
			$array[$id_tarea]['sintoma'] = $array_sintoma[$id_tarea];
			$array[$id_tarea]['causa_basica'] = $array_causa_basica[$id_tarea];
			$array[$id_tarea]['zona_maquina'] = $array_zona_maquina[$id_tarea];
			$array[$id_tarea]['cargo'] = $array_cargo[$id_tarea];

			// echo "\n<pre>$id_tarea : count = ";print_r(count($array_zona_maquina[$id_tarea]));
			if($array_nom_zona_maquina[$id_tarea]){
				$array[$id_tarea]['cadena_zonasmaquina'] = implode(', ',$array_nom_zona_maquina[$id_tarea]);
			}else{
				$array[$id_tarea]['cadena_zonasmaquina'] = '';
			}
		}

		return $array;
    }

	/**
	* Consulta tareas activos a partir de un nodo del arbol taxomonico
	* usado en consultas tareas por activos
	**/
    public function lista_tareas_taxonomia_activos($id_estructura_arbol){
		// Obtener nodos hijos del nodo taxonomico activo elegido
		$cond = '';
		if($id_estructura_arbol){
			$ids = (new Consultas)->hijosNodo('TAXONOMIA', $id_estructura_arbol);
			$cond = 'tarea_teorica.id_estructura_arbol IN ('.$ids['ids'].')  AND ';
		}

		// echo "<pre>";print_r($ids);die;
		
		$query = "
			SELECT DISTINCT
				tarea_teorica.id_tarea_teorica, 
				tarea_politica.id_tarea_politica,
				CONCAT(UPPER(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END)),' (',TRIM(nodo_padre.nombre),')') AS complemento,
				sintoma_tarea_politica.id_sintoma, 
				causa_basica_tarea_politica.id_causa_basica, 
				zona_maquina_tarea_politica.id_zona_maquina, 
				tarea_teorica.tiempo_ejecucion,
				tarea_teorica_cargo.id_cargo, 
				cargo.nombre AS cargo
			FROM tarea_teorica
			INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion AND accion.activate = 1
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			LEFT JOIN estructura_arbol ON  estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol
			LEFT JOIN estructura_arbol AS nodo_padre ON nodo_padre.id_estructura_arbol = estructura_arbol.estructura_arbol_padre_id
			LEFT JOIN tarea_politica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
				AND tarea_politica.activate = 1
			LEFT JOIN sintoma_tarea_politica on sintoma_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND sintoma_tarea_politica.activate = 1
			LEFT JOIN causa_inmediata_tarea_politica ON causa_inmediata_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND causa_inmediata_tarea_politica.activate = 1
			LEFT JOIN causa_basica_tarea_politica ON causa_basica_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND causa_basica_tarea_politica.activate = 1
			LEFT JOIN zona_maquina_tarea_politica ON zona_maquina_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND zona_maquina_tarea_politica.activate = 1
			LEFT JOIN permiso_trabajo_tarea_politica ON permiso_trabajo_tarea_politica.id_tarea_politica = tarea_politica.id_tarea_politica
				AND permiso_trabajo_tarea_politica.activate = 1
			LEFT JOIN tarea_teorica_cargo ON tarea_teorica_cargo.id_tarea_teorica = tarea_teorica.id_tarea_teorica
			LEFT JOIN cargo ON tarea_teorica_cargo.id_cargo = cargo.id_cargo
			WHERE $cond 
			CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN parte.activate = 1 WHEN tarea_teorica.id_complemento IS NOT NULL THEN complemento.activate = 1 END
    	"; // echo"<pre>";print_r($query);die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array = [];$array_sintoma = [];$array_causa_basica = [];$array_zona_maquina = [];$array_cargo = [];
		foreach ($result AS $value) {
			$array[$value['id_tarea_politica']] = [
				'id_tarea_teorica' => $value['id_tarea_teorica'],
				'nombre' => strtoupper($value['complemento']),
				'tiempo_ejecucion' => $value['tiempo_ejecucion'],
			];
			
			if($value['id_sintoma'])
				$array_sintoma[$value['id_tarea_politica']][$value['id_sintoma']] = $value['id_sintoma'];

			if($value['id_causa_basica'])
				$array_causa_basica[$value['id_tarea_politica']][$value['id_causa_basica']] = $value['id_causa_basica'];
			
			if($value['id_zona_maquina'])
				$array_zona_maquina[$value['id_tarea_politica']][$value['id_zona_maquina']] = $value['id_zona_maquina'];
			
			if($value['id_cargo'])
				$array_cargo[$value['id_tarea_politica']][$value['id_cargo']] = $value['cargo'];
		}

		foreach($array AS $id_tarea => $tarea){
			$array[$id_tarea]['sintoma'] = $array_sintoma[$id_tarea];
			$array[$id_tarea]['causa_basica'] = $array_causa_basica[$id_tarea];
			$array[$id_tarea]['zona_maquina'] = $array_zona_maquina[$id_tarea];
			$array[$id_tarea]['cargo'] = $array_cargo[$id_tarea];
		}

		return $array;
    }

	public function Empleadoscargo(){
		$query = (new Query())
	        ->select([
	        	'cargo' => 'car.nombre',
	        	'codigo' => 'emp.codigo',
	        	'id_empleado' => 'emp.id_empleado',
	        	'nombre_empleado' => "CONCAT(trim(emp.nombre), ' ',trim(emp.apellido))",
	        ])
	        ->from('empleado_cargo as emp_car')
			->join('INNER JOIN', 'cargo AS car', "car.id_cargo = emp_car.id_cargo AND car.activate = 1")
	        ->join('INNER JOIN', 'empleado as emp', 'emp.id_empleado = emp_car.id_empleado  AND emp.activate = 1 AND emp.id_empresa = '.Yii::$app->user->identity->id_empresa);
	    return $query->all();
	}

/*
	public function listadoPartes($id_tarea_teorica = null){
		$cond1 = '';$cond2 = '';$cantidad = '1 AS cantidad';
		if($id_parte_marca){
			$cond1 = ' AND 1 = 2';
			$cond2 = "AND part_marc.id_parte_marca = $id_parte_marca AND part_marc_ubic.id_parte_marca_ubicacion = $id_parte_marca_ubicacion";

			$cantidad = "(SELECT cantidad FROM orden_parte AS ord_part WHERE 
				ord_part.parte_marca_id = $id_parte_marca AND ord_part.parte_marca_ubicacion_id = $id_parte_marca_ubicacion AND ord_part.orden_trabajo_id = $id_orden
				AND id_orden_parte IN (
				  select max(id_orden_parte) from orden_parte 
					WHERE parte_marca_id = $id_parte_marca AND parte_marca_ubicacion_id = $id_parte_marca_ubicacion AND orden_trabajo_id = $id_orden
				)
			) AS cantidad";
		}

		$query = "
			SELECT
			  prov.id_proveedor,
			  CONCAT(part.id_parte,'-',part_marc.id_parte_marca,'-',part_marc_ubic.id_parte_marca_ubicacion) AS id,
			  prov.descripcion AS proveedor,
			  CONCAT(part.nombre,' - ',part.referencia_principal,' - ',marc.nombre,' - ',sist_medi.nombre, ' $0') AS nombre_parte,
			  part.nombre AS parte,
			  sist_medi.nombre AS sistema_medida,
			  0 AS valor_nuevo,
			  $cantidad
			FROM parte AS part
			INNER JOIN parte_marca AS part_marc ON part.id_parte = part_marc.parte_id AND part_marc.activate = 1
			INNER JOIN parte_marca_ubicacion AS part_marc_ubic ON part_marc_ubic.parte_marca_id = part_marc.id_parte_marca AND part_marc_ubic.activate = 1
			INNER JOIN marca AS marc ON marc.id_marca = part_marc.marca_id
			INNER JOIN sistema_medida AS sist_medi ON sist_medi.id_sistema_medida = part_marc.unidad_medida_id
			INNER JOIN proveedor AS prov ON prov.id_proveedor = part_marc_ubic.id_proveedor
			WHERE part.id_empresa = ".Yii::$app->user->identity->id_empresa." AND part.activate = 1 $cond2
			GROUP BY 1,3,4,5,6,7,8 -- Se agrupa por que se duplica por la localidad
			ORDER BY nombre_parte
    	"; // echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_partes = [];$i=0;
		foreach ($result as  $value) {
			$ind = $value['id'];
			if($value['id'] == '-1')$ind = $i++;
			$array_partes[ucfirst($value['proveedor'])][$ind]['id_proveedor'] = $value['id_proveedor'];
			$array_partes[ucfirst($value['proveedor'])][$ind]['nombre_parte'] = ucfirst(trim($value['nombre_parte']));
			$array_partes[ucfirst($value['proveedor'])][$ind]['parte'] = ucfirst(trim($value['parte']));
			$array_partes[ucfirst($value['proveedor'])][$ind]['cantidad'] = $value['cantidad'];
			$array_partes[ucfirst($value['proveedor'])][$ind]['sistema_medida'] = ucfirst($value['sistema_medida']);
			$array_partes[ucfirst($value['proveedor'])][$ind]['valor'] = $value['valor_nuevo'];
		}
		// echo "<pre>";print_r($array_partes);
		return $array_partes;
	}
*/

	public function listadoPartes($nombre=null){
		$cond = '';
		if($nombre){
			$cond = " WHERE nombre LIKE '%".$nombre."%' OR referencia_inteligente LIKE '%".$nombre."%' OR extension LIKE '%".$nombre."%'";
		}
		$query = "
			SELECT * FROM lista_partes $cond
    	";
		// echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		// return $result;
		$array_parte = [];
		foreach ($result as $key => $value) {
			$array_parte[$value['identificador']] = $value;
		}
		return $array_parte;
	}

	/**
	** Consulta listado de partes agregadas a una tarea en su caracterizacion
	** Se consulta la cantidad de inventario por cada parte y extension.
	** Se usa en ordenes de trabajo (planeacion, ejecucion y cierre), partes.
	**/
	public function inventarioInfomante($id_parte, $varbodega='bodegas_busqueda_repuestos'){
		// echo "<pre>";print_r(Yii::$app->params[$varbodega]);die;
		ini_set('default_socket_timeout', 600); 

		$Parte = Parte::find()
			->where("id_parte=:id_parte", [":id_parte" => $id_parte])
		->All();

		$array_data = [];
		$array_partes = [];
		$fuente_datos = '';
		foreach($Parte AS $parte){
			$cant_marcas = 0;
			foreach($parte->parteMarcas AS $parteMarcas){
				$array_data = [];
				if($parteMarcas->activate == 1){
					if($parteMarcas->referencia_alterna){
						$array_data[htmlspecialchars(trim($parteMarcas->referencia_alterna))] = TRIM($parte['referencia_inteligente']);
					}else{
						$array_data[-1] = TRIM($parte['referencia_inteligente']);
					}

					$cantidad_existente = 0;
					if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						$parametros = array(
							'id_empresa' => Yii::$app->params['id_empresa_infomante'],
							'bodegas_busqueda' => Yii::$app->params['bodegas_busqueda_repuestos'],
							'cod_tarea' => $array_data,
						);

						// echo "<pre>";print_r($parametros);die('----');
						$soapURL = Yii::$app->params['consumo_ws_infomante'];
						$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
						$client = new \SoapClient(
							$soapURL, 
							array(
								'wsdl_cache' => 0
								, 'trace' => true
								, "exceptions" => true
								, 'cache_wsdl' => WSDL_CACHE_NONE
								, 'connection_timeout' => 5000
							)
						);
	
						$client->__setSoapHeaders($header);
						$result = json_decode($client->getExistencias($parametros));
						// echo "<pre>result";print_r($result);die;
						$cantidad_existente = $result->cantidad;
						$cantidad_disponible = $result->cantidad;
						$fuente_datos = 'consumo_ws_infomante';
						if ($result->code == '99') {
							$transaction->rollback();
							Yii::error("Error al crear planeacion INFOMANTE: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.VehiculoController");
							return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$result->response.'</em></label>'));
						}
					}

					if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
						if($parteMarcas->marca_id){
							try {
								$client = new \SoapClient(
									Yii::$app->params['consumo_ws_siesa']['Ip'], 
									array(
										'wsdl_cache' => 0
										, 'trace' => true
										, "exceptions" => true
										, 'cache_wsdl' => WSDL_CACHE_NONE
										, 'connection_timeout' => 5000
										, 'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
									)
								);

								$pvstrxmlParametros = '
									<Consulta>  
										<NombreConexion>'.Yii::$app->params['consumo_ws_siesa']['NombreConexion'].'</NombreConexion>  
										<IdCia>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</IdCia> 
										<IdProveedor>'.Yii::$app->params['consumo_ws_siesa']['IdProveedor'].'</IdProveedor>  
										<IdConsulta>INVENTARIO</IdConsulta> 
										<Usuario>'.Yii::$app->params['consumo_ws_siesa']['Usuario'].'</Usuario> 
										<Clave>'.Yii::$app->params['consumo_ws_siesa']['Clave'].'</Clave> 
										<Parametros> 
											<p_id>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</p_id>
											<p_bod>'.Yii::$app->params[$varbodega][0].'</p_bod> 
											<p_ref>'.TRIM($parte['referencia_inteligente']).'</p_ref>
											<p_ext>'.($parteMarcas->referencia_alterna?TRIM(htmlspecialchars($parteMarcas->referencia_alterna)):'%').'</p_ext>
										</Parametros>
									</Consulta>
								';

								$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros'=>$pvstrxmlParametros));
// Yii::error("pvstrxmlParametros ".  $pvstrxmlParametros.' <pre>Resultado: '.print_r($result->EjecutarConsultaXMLResult->any ,true), "error", "application.controller.ConsultaModel");
								// echo "<pre>";print_r($result->EjecutarConsultaXMLResult);
								$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
								// print_r($a);

								$cantidad_existente = round($a['NewDataSet']['Resultado']['f_cant_existencia'],2);
								$cantidad_disponible = round($a['NewDataSet']['Resultado']['f_cant_disponible'],2);
								$ubicacion = $a['NewDataSet']['Resultado']['v400_id_ubicacion_aux'];
								$fuente_datos = 'consumo_ws_siesa';
							} catch (\Exception $sp) {
								Yii::error("Error Consulta partes SIESA ".  $sp, "error", "application.controller.ConsultaModel");
								// echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');

								$data = $this->inventarioDataImportadaSiesa(TRIM($parte['referencia_inteligente']), TRIM($parteMarcas->referencia_alterna));
								$cantidad_existente = round($data[0]['cant_existencia'],2);
								$cantidad_disponible = round($data[0]['cant_disponible'],2);
								$ubicacion = $data[0]['ubicacion'];
								$fuente_datos = '0';
							}
						}else{
							$cantidad_existente = 'ND';
							$cantidad_disponible = 'ND';
							$ubicacion = '';
						}
					}

					if($parteMarcas->id_parte_marca){
						$id = $parteMarcas->id_parte_marca;
						$identificador = 'partemarca-'.$id;
						$referencia_inteligente = TRIM($parte->referencia_inteligente);
						$nombre = TRIM($parte->nombre);
						$extension = TRIM($parteMarcas->referencia_alterna);
						$descripcion_extension = TRIM($parteMarcas->descripcion_extension);
						$unidad_medida = TRIM($parte->unidadMedidaCompra->nombre);
					}else{
						$id = $parte->id_parte;
						$identificador = 'parte'.$id;
						$referencia_inteligente = TRIM($parte->referencia_inteligente);
						$nombre = TRIM($parte->nombre);
						$extension = null;
						$descripcion_extension = null;
						$unidad_medida = TRIM($parte->unidadMedidaCompra->nombre);
					}

					foreach($parteMarcas->parteMarcaRelacionTmaestras AS $data_parte_marcas){
						if($data_parte_marcas->activate == 1){
							$calidad_parte = TRIM($data_parte_marcas->calidadRepuesto->nombre);
							$caducidad = TRIM($data_parte_marcas->caducidad);
						}
					}
 
					$cantidad_inventario = 0;
					foreach($parteMarcas->inventarios AS $inventario){
						if($inventario->activate == 1){
							$query = "
								SELECT sum(cantidad) as cantidad_inventario FROM movimientos_inventario WHERE id_parte = $id_parte
							";
							$result = Yii::$app->db->createCommand($query)->queryOne();
							$cantidad_existente = $result['cantidad_inventario'];
							$cantidad_inventario = $result['cantidad_inventario'];
						}
					}

					$DataVarGrantia = SistemaMedida::findOne($parteMarcas->unidad_medida_garantia);

					$array_partes[$id] = [
						'nombre' => '<em><b>Datos parte : </b></em><span style="color:#858789"><b>'.$referencia_inteligente.'</b></span> / '.$nombre.' '.'<br/><em><b>Datos Extensión : </b></em> <span style="color:#858789"><b>'.$extension.'</b></span> / '.$descripcion_extension,
						'referencia_inteligente' => $referencia_inteligente,
						'extension' => $extension,
						'descripcion_extension' => $descripcion_extension,
						'unidad_medida' => TRIM($parte->unidadMedidaCompra->nombre)?TRIM($parte->unidadMedidaCompra->nombre):'',
						'calidad_parte' => $calidad_parte,
						'caducidad' => $caducidad,
						'variable_garantia' => $DataVarGrantia->attributes['nombre']?$DataVarGrantia->attributes['nombre']:'',
						'valor_garantia' => TRIM($parteMarcas->valor_garantia)?TRIM($parteMarcas->valor_garantia):'',
						'identificador' => base64_encode($identificador),
						'cantidad_existente' => isset($cantidad_existente)?$cantidad_existente:0,
						'cantidad_inventario' => isset($cantidad_disponible)?$cantidad_disponible:$cantidad_inventario,
						'ubicacion' => $ubicacion?$ubicacion:'',
						'fuente_datos' => $fuente_datos,
					];

					$cant_marcas++;
				}
			}

			// SI NO TIENE MARCAS CREADAS O ESTAN INACTIVAS
			if($cant_marcas == 0){
				$array_data[-1] = TRIM($parte['referencia_inteligente']);

				if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
					$parametros = array(
						'id_empresa' => Yii::$app->params['id_empresa_infomante'],
						'bodegas_busqueda' => Yii::$app->params['bodegas_busqueda_repuestos'],
						'cod_tarea' => $array_data,
					);

					// echo "<pre>";print_r($parametros);die;
					$soapURL = Yii::$app->params['consumo_ws_infomante'];
					$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
					$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
					$client->__setSoapHeaders($header);
					$result = json_decode($client->getExistencias($parametros));
					// echo "<pre>result";print_r($result);die;
					if ($result->code == '99') {
						$transaction->rollback();
						Yii::error("Error al crear planeacion INFOMANTE: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.VehiculoController");
						return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$result->response.'</em></label>'));
					}
				}

				$array_partes[$parte->id_parte] = [
					'nombre' => TRIM($parte->referencia_inteligente).' - '.TRIM($parte->nombre),
					'referencia_inteligente' => TRIM($parte->referencia_inteligente),
					'unidad_medida' => trim($parte->unidadMedidaCompra->nombre),
					'cantidad_inventario' => isset($result->cantidad)?$result->cantidad:$cantidad_inventario,
				];
			}
		}

		return $array_partes;
	}

	/**
	** Consulta valor costo promedio de las entradas en almacen almacen para una parte dada
	** Se suministros inventario.
	**/
	public function inventarioCostosParte($id_parte, $id_parte_marca = null){
		$cond_parte_marca = "";
		if($id_parte_marca){
			$cond_parte_marca = " AND mov_inv.id_parte_marca = $id_parte_marca";
		}
		$query = "
			SELECT 
				(
					CASE WHEN impuestos.valor IS NULL THEN
					  ROUND(sum(mov_inv.valor_total_con_iva)/sum(mov_inv.cantidad),2)
					ELSE 
						ROUND(
						  sum(mov_inv.valor_total_con_iva)/sum(mov_inv.cantidad)
						  -
						  (sum(mov_inv.valor_total_con_iva)/sum(mov_inv.cantidad))* (impuestos.valor/100)+1
						,2)
					END
				) AS costo_promedio
				, ROUND(sum(mov_inv.valor_total_con_iva)/sum(mov_inv.cantidad),2) AS costo_promedio_con_iva
			FROM movimientos_inventario AS mov_inv
			LEFT JOIN (
			  SELECT 
				par_par_atr.*
			  FROM parte_parte_atributo AS par_par_atr
			  INNER JOIN parte_atributo AS par_atr ON par_atr.id_parte_atributo = par_par_atr.id_parte_atributo
				AND par_atr.codigo = 'IVA' AND par_atr.activate = 1
			  WHERE par_par_atr.activate = 1
			) AS impuestos ON impuestos.id_parte = mov_inv.id_parte AND impuestos.id_parte_marca = mov_inv.id_parte_marca
			WHERE mov_inv.id_parte = $id_parte $cond_parte_marca
			AND (mov_inv.id_tipo_transaccion IN (12) OR mov_inv.id_tipo_transaccion IS NULL) -- 12 = ENTRADAS ALMACEN
		";
		return $result = Yii::$app->db->createCommand($query)->queryOne();
	}

	/**
	** Consulta las bodegas donde hay entradas de una parte
	** Se suministros inventario.
	**/
	public function bodegasInventarioParte($id_parte, $id_parte_marca){
		$query = "
			SELECT 
				id_bodega, bodega
			FROM movimientos_inventario 
			WHERE (id_tipo_transaccion = 12 OR id_tipo_transaccion IS NULL) -- 12 = ENTRADAS ALMACEN
				AND id_parte = $id_parte 
				AND id_parte_marca = $id_parte_marca 
				AND id_bodega IS NOT NULL 
		";
		return $result = Yii::$app->db->createCommand($query)->queryAll();
	}

	/**
	** Consulta listado de partes incluidas en un activo dentro de una bodega
	** Se consulta la cantidad de inventario por cada parte y extension incluida en uno o más activos.
	** Se suministros inventario.
	**/
	public function inventarioActivoParte($id_parte, $id_bodega=null, $nueva_parte=null){		
		$cadena_activos = '';$cond_activos = '';
		if(!empty($id_bodega)){
			$Bodega = Bodega::findOne([$id_bodega]);

			if( $Bodega->attributes['id_arbol'] == 1){
				$cadena_activos = (new consultas)->hijosNodo('ACTIVO', $Bodega->attributes['id_estructura_arbol'])['ids'];
			}else{
				$BodegaActivo = BodegaActivo::find()
					->join('inner join', 'activo', 'activo.id_activo = bodega_activo.id_activo')
					->join('inner join', 'parte', 'activo.id_parte = parte.id_parte AND parte.activate = 1 AND parte.id_parte = '.$id_parte)
					->where('bodega_activo.id_bodega=:id_bodega AND bodega_activo.activate=:activate', [':id_bodega' => $id_bodega, ':activate' => 1])
				->All();
				if($BodegaActivo){
					foreach($BodegaActivo AS $data){
						$cadena_activos.= $data->activo->id_estructura_arbol.',';
					}
					$cadena_activos = TRIM($cadena_activos,',');
				}else{
					$cadena_activos = '-1';
				}
			}

			// die('cadena_activos = '.$cadena_activos);
			if($cadena_activos){
				$cond_activos = " AND act.id_estructura_arbol IN ($cadena_activos)";
			}
		}
		
		if($nueva_parte == 1){
			$cond_activos = '';
		}

		// Consulta inventario activos
		$query = (new Query())
	        ->select([
				'id_activo' => 'act.id_activo',
				'cod_activo' => 'act.codigo',
				'valor_actual' => 'act.valor_actual',
	        	'id_parte' => 'par.id_parte',
	        	'referencia_inteligente' => "par.referencia_inteligente",
	        	'nombre_segun_empresa' => "par.nombre",
	        	'nombre_segun_fabricante' => 'par.nombre_fabricante',
	        	'id_parte_marca' => 'par_mar.id_parte_marca',
				'extension' => 'par_mar.referencia_alterna',
				'descripcion_extension' => 'par_mar.descripcion_extension',
	        	'valor_limite' => 'par_mar.valor_limite',
	        	'valor_nuevo' => 'par_mar.valor_nuevo',	
				'unidad_medida_compra' => 'sis_med_com.nombre',
				'calidad_parte' => 'cal_rep.nombre',
				'variable_garantia' => 'sis_med_gar.nombre',
				'valor_garantia' => 'par_mar.valor_garantia',
				'caducidad' => 'pm_rel_tma.caducidad',
				'id_bodega' => 'bod_act.id_bodega',
				'id_ubicacion' => 'bod_act.id_ubicacion',
	        ])
	        ->from('parte AS par')
	        ->join('LEFT JOIN', 'sistema_medida AS sis_med_com', 'sis_med_com.id_sistema_medida = `par`.unidad_medida_adicional_id')
	        ->join('INNER JOIN', 'parte_marca AS par_mar', 'par_mar.parte_id = par.id_parte AND par_mar.activate = 1')
	        ->join('LEFT JOIN', "activo AS act", "act.id_parte = par.id_parte AND act.id_parte_marca = par_mar.id_parte_marca $cond_activos")
	        ->join('LEFT JOIN', 'parte_marca_relacion_tmaestra AS pm_rel_tma', ' pm_rel_tma.id_parte_marca = `par_mar`.id_parte_marca AND pm_rel_tma.activate = 1')
	        ->join('LEFT JOIN', 'calidad_repuesto AS cal_rep', 'cal_rep.id_calidad_repuesto = pm_rel_tma.id_calidad_repuesto')
	        ->join('LEFT JOIN', 'sistema_medida AS sis_med_gar', 'sis_med_gar.id_sistema_medida = `par_mar`.unidad_medida_garantia')
	        ->join('LEFT JOIN', 'bodega_activo AS bod_act', 'bod_act.id_activo = `act`.id_activo AND bod_act.activate = 1')
			->where("par.activate=:pactivate AND par.id_empresa=:id_empresa AND (par.id_parte=:pidparte $cond_activos)",[':pidparte' => $id_parte, ':pactivate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
	        ->orderBy('par.nombre');

		$array = [];
		foreach($query->all() AS $key => $value){
			$marca_activo = MarcaActivo::find()
				->Where('activate=:activate',[':activate' => 1])
				->orderBy('fecha_creacion DESC')
				->Limit(2)
				->asArray()
			->All();

			$valorMonitoreoCondicion = ValorMonitoreoCondicionActivo::find()
				->Where('id_activo=:id_activo AND activate=:activate',[':id_activo' => $value['id_activo'], ':activate' => 1])
			->One();

			if($marca_activo[0]['id_calidad_repuesto'] != $marca_activo[1]['id_calidad_repuesto'] || !$valorMonitoreoCondicion){
				$valor_limite_uso = $value['valor_limite'];
				$variable_ultima_actualizacion = $value['valor_nuevo'];

				$divisor = ($value['valor_nuevo']-$value['valor_limite']);
				$precio_unidad_medida = $value['valor_actual']/($divisor==0?1:$divisor);
				$value['costo_con_iva'] = $precio_unidad_medida*($variable_ultima_actualizacion-$valor_limite_uso);
			}else{
				$valor_limite_uso = $valorMonitoreoCondicion->attributes['valor_uso_limite'];
				$variable_ultima_actualizacion = $valorMonitoreoCondicion->attributes['valor_desgaste'];

				$divisor = ($value['valor_nuevo']-$value['valor_limite']);
				$precio_unidad_medida = $value['valor_actual']/($divisor==0?1:$divisor);
				$value['costo_con_iva'] = $precio_unidad_medida*($variable_ultima_actualizacion-$valor_limite_uso);
			}

			$cond_activo = '';
			if($value["id_activo"]){
				$cond_activo = 'activo.id_activo = '.$value["id_activo"].' AND ';
			}

			$value["cantidad"] = BodegaActivo::find()
				->join('INNER JOIN', 'activo', 'activo.id_activo = bodega_activo.id_activo AND activo.id_parte = '.$value["id_parte"].' AND activo.id_parte_marca = '.$value["id_parte_marca"])
				->Where("$cond_activo bodega_activo.id_bodega=:id_bodega AND bodega_activo.activate=:activate",[':id_bodega' => $value["id_bodega"], ':activate' => 1])
			->count();

			if(Yii::$app->params['tipo_letra'] == 'none')
				$array[$key] = $value;
			if(Yii::$app->params['tipo_letra'] == 'uppercase')
				$array[$key] = array_map('strtoupper', $value);
			if(Yii::$app->params['tipo_letra'] == 'lowercase')
				$array[$key] = array_map('strtolower', $value);
			if(Yii::$app->params['tipo_letra'] == 'capitalize')
				$array[$key] = array_map('ucfirst', array_map('strtolower', $value));
		}

		// Consulta inventario partes
		$cond_bodega = '';
		if($id_bodega){
			$cond_bodega = " AND inv.id_bodega = $id_bodega";
		}

		$query = (new Query())
	        ->select([
				// 'id_activo' => 'act.id_activo',
				// 'cod_activo' => 'act.codigo',
				// 'valor_actual' => 'act.valor_actual',
	        	'id_parte' => 'par.id_parte',
	        	'referencia_inteligente' => "par.referencia_inteligente",
	        	'nombre_segun_empresa' => "par.nombre",
	        	'nombre_segun_fabricante' => 'par.nombre_fabricante',
	        	'id_parte_marca' => 'par_mar.id_parte_marca',
				'extension' => 'par_mar.referencia_alterna',
				'descripcion_extension' => 'par_mar.descripcion_extension',
	        	'valor_limite' => 'par_mar.valor_limite',
	        	'valor_nuevo' => 'par_mar.valor_nuevo',	
				'unidad_medida_compra' => 'sis_med_com.nombre',
				'calidad_parte' => 'cal_rep.nombre',
				'variable_garantia' => 'sis_med_gar.nombre',
				'valor_garantia' => 'par_mar.valor_garantia',
				'caducidad' => "CAST(inv.fecha_caducidad AS date)",
				'id_bodega' => 'inv.id_bodega',
				'id_ubicacion' => 'inv.id_ubicacion',
				'cantidad' => 'inv.cantidad_inventario',
				'costo_con_iva' => 'inv.precio_con_iva',
	        ])
	        ->from('parte AS par')
	        ->join('LEFT JOIN', 'sistema_medida AS sis_med_com', 'sis_med_com.id_sistema_medida = `par`.unidad_medida_adicional_id')
	        ->join('INNER JOIN', 'parte_marca AS par_mar', 'par_mar.parte_id = par.id_parte AND par_mar.activate = 1')
	        ->join('INNER JOIN', "inventario AS inv", "inv.id_parte_marca = par_mar.id_parte_marca $cond_bodega")
	        ->join('LEFT JOIN', 'parte_marca_relacion_tmaestra AS pm_rel_tma', ' pm_rel_tma.id_parte_marca = `par_mar`.id_parte_marca AND pm_rel_tma.activate = 1')
	        ->join('LEFT JOIN', 'calidad_repuesto AS cal_rep', 'cal_rep.id_calidad_repuesto = pm_rel_tma.id_calidad_repuesto')
	        ->join('LEFT JOIN', 'sistema_medida AS sis_med_gar', 'sis_med_gar.id_sistema_medida = `par_mar`.unidad_medida_garantia')
			->where("par.activate=:pactivate AND par.id_empresa=:id_empresa AND (par.id_parte=:pidparte)",[':pidparte' => $id_parte, ':pactivate' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa])
	        ->orderBy('par.nombre');
		foreach($query->all() AS $key => $value){
			if(Yii::$app->params['tipo_letra'] == 'none')
				$array[$key] = $value;
			if(Yii::$app->params['tipo_letra'] == 'uppercase')
				$array[$key] = array_map('strtoupper', $value);
			if(Yii::$app->params['tipo_letra'] == 'lowercase')
				$array[$key] = array_map('strtolower', $value);
			if(Yii::$app->params['tipo_letra'] == 'capitalize')
				$array[$key] = array_map('ucfirst', array_map('strtolower', $value));
		}

// echo "<pre>";print_r($array);die;
		return $array;

	}

	public function inventarioDataImportadaSiesa($referencia_inteligente, $extension=null){	
		$query = (new Query())
		->distinct()
		->select([
			'cant_existencia' => 'cant_existencia',
			'cant_disponible' => 'cant_disponible',
			'ubicacion' => "cod_ubicacion",
		])
		->from('temp_inventario_siesa')
		->andFilterWhere(['=', 'referencia_inteligente', TRIM($referencia_inteligente)])
		->andFilterWhere(['=', 'extension', TRIM($extension)]);
		
		return $query->all();
	}

	public function salidasDataImportadaSiesa($id_orden_trabajo, $id_tarea_solicitada=null, $id_estado, $referencia_inteligente=null, $extension=null){	
		$query = (new Query())
		->distinct()
		->select([
			'f350_id_tipo_docto' => 'codigo_documento_transaccion',
			'f470_id_fecha' => 'fecha_transaccion',			
			'nro_documento' => "numero_documento_transaccion",
			'orden_interno' => "f470_rowid",
			'f120_referencia' => "referencia_inteligente",
			'f120_descripcion' => "descripcion_parte",
			'f121_id_ext1_detalle' => "extension",
			'unidad_medida' => "unidad_medida",
			'f470_cant_1' => "cantidad_salida",
			'valor_total' => "costo_promedio_salida",
			'f350_referencia' => "codigo_documento",
			'f350_notas' => "notas_documento",
			'f470_notas' => "concat('id_tarea_administremos = ',id_tarea_solicitada,' ||')",
			'f470_rowid_mov_inv_base_nota' => "f470_rowid_mov_inv_base_nota",
		])
		->from('temp_movimientos_siesa')
		->andFilterWhere(['=', 'id_orden_trabajo', $id_orden_trabajo])
		->andFilterWhere(['=', 'id_tarea_solicitada', $id_tarea_solicitada])
		->andFilterWhere(['=', 'f350_ind_estado', $id_estado])
		->andFilterWhere(['=', 'trim(referencia_inteligente)', $referencia_inteligente])
		->andFilterWhere(['=', 'trim(extension)', $extension])
		->andFilterWhere(['=', 'f350_id_clase_docto', Yii::$app->params['id_codigo_sa_siesa']]);

		return $query->all();
	}

	public function entradasDataImportadaSiesa($nro_documento, $id_estado, $referencia_inteligente, $extension){	
		$query = (new Query())
		->distinct()
		->select([
			'f350_id_tipo_docto' => 'codigo_documento_transaccion',
			'f470_id_fecha' => 'fecha_transaccion',			
			'nro_documento' => "numero_documento_transaccion",
			'orden_interno' => "f470_rowid",
			'f120_referencia' => "referencia_inteligente",
			'f120_descripcion' => "descripcion_parte",
			'f121_id_ext1_detalle' => "extension",
			'unidad_medida' => "unidad_medida",
			'f470_cant_1' => "cantidad_salida",
			'valor_total' => "costo_promedio_salida",
			'f350_referencia' => "codigo_documento",
			'f350_notas' => "notas_documento",
			'f470_notas' => "concat('id_tarea_administremos = ',id_tarea_solicitada,' ||')",
			'f470_rowid_mov_inv_base_nota' => "f470_rowid_mov_inv_base_nota",
		])
		->from('temp_movimientos_siesa')
		->andFilterWhere(['=', 'numero_documento_transaccion', $nro_documento])
		->andFilterWhere(['=', 'f350_ind_estado', $id_estado])
		->andFilterWhere(['=', 'trim(referencia_inteligente)', $referencia_inteligente])
		->andFilterWhere(['=', 'trim(extension)', $extension])
		->andFilterWhere(['=', 'f350_id_clase_docto', Yii::$app->params['id_codigo_ead_siesa']]);

		return $query->all();
	}

	/**
	** Consulta listado de partes agregadas a una tarea en su caracterizacion
	** Se usa en ordenes de trabajo (planeacion, ejecucion y cierre).
	**/
	public function ListadoPartesTareaTeorica($id_tarea_teorica=null, $fuente=null){
		$partes = ParteTareaTeorica::find()
			->where("id_tarea_teorica=:id_tarea_teorica AND activate=:activate", [":id_tarea_teorica" => $id_tarea_teorica, "activate" => 1])
		->All();
		$array = [];
		if($partes){
			foreach ($partes as $key => $value) {
				$cant_marcas = 0;
				foreach($value->parte->parteMarcas AS $parteMarcas){
					$array_data = [];
					// Validar que solo tome en cuenta solo las extensiones asignadas a la tarea teorica
					if($parteMarcas->activate == 1 && $value->id_parte_marca == $parteMarcas->id_parte_marca){
						if($parteMarcas->referencia_alterna){
							$array_data[htmlspecialchars(trim($parteMarcas->referencia_alterna))] = TRIM($value->parte->referencia_inteligente);
						}else{
							$array_data[-1] = TRIM($value->parte->referencia_inteligente);
						}

						// Obtener inventario iniclal administremos
						foreach($parteMarcas->inventarios AS $invent){
							if($invent->activate == 1){
								$cantidad_inventario = number_format($invent->cantidad_inventario,0);
							}
						}

						// Si esta activo el WS en administremos
						if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
							if($fuente <> 'masiva_tareas'){
								$parametros = array(
									'id_empresa' => Yii::$app->params['id_empresa_infomante'],
									'bodegas_busqueda' => Yii::$app->params['bodegas_busqueda_repuestos'],
									'cod_tarea' => $array_data,
								);

								// echo "<pre>";print_r($parametros);
								$soapURL = Yii::$app->params['consumo_ws_infomante'];
								$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
								$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
								$client->__setSoapHeaders($header);
								$result = json_decode($client->getExistencias($parametros));
								// echo "<pre>result";print_r($result);die;
								if ($result->code == '99') {
									$transaction->rollback();
									Yii::error("Error al crear planeacion INFOMANTE: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.VehiculoController");
									return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$result->response.'</em></label>'));
								}
								$cantidad_inventario = $result->cantidad;
								$fuente_datos = 'consumo_ws_infomante';
							}
						}

						if(isset(Yii::$app->params['consumo_ws_siesa']) && !empty(Yii::$app->params['consumo_ws_siesa'])){
							if($fuente <> 'masiva_tareas'){
								if(TRIM($parteMarcas->marca_id)){
									try {
										$client = new \SoapClient(
											Yii::$app->params['consumo_ws_siesa']['Ip'], 
											array(
												'wsdl_cache' => 0
												, 'trace' => true
												, "exceptions" => true
												, 'cache_wsdl' => WSDL_CACHE_NONE
												, 'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
											)
										);

										//---------------------------------CONSULTA INFORMACIÓN TERCERO SOLICITANTE EN SIESA
										$pvstrxmlParametros = '
											<Consulta>  
												<NombreConexion>'.Yii::$app->params['consumo_ws_siesa']['NombreConexion'].'</NombreConexion>  
												<IdCia>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</IdCia> 
												<IdProveedor>'.Yii::$app->params['consumo_ws_siesa']['IdProveedor'].'</IdProveedor>  
												<IdConsulta>INVENTARIO</IdConsulta> 
												<Usuario>'.Yii::$app->params['consumo_ws_siesa']['Usuario'].'</Usuario> 
												<Clave>'.Yii::$app->params['consumo_ws_siesa']['Clave'].'</Clave> 
												<Parametros> 
													<p_id>'.Yii::$app->params['consumo_ws_siesa']['IdCia'].'</p_id>
													<p_bod>'.Yii::$app->params['bodegas_busqueda_repuestos'][0].'</p_bod> 
													<p_ref>'.TRIM($value->parte->referencia_inteligente).'</p_ref>
													<p_ext>'.(TRIM($parteMarcas->referencia_alterna)?TRIM(htmlspecialchars($parteMarcas->referencia_alterna)):'%').'</p_ext>
												</Parametros>
											</Consulta>
										';

										$result = $client->EjecutarConsultaXML(array('pvstrxmlParametros'=>$pvstrxmlParametros));
										// echo "<pre>";print_r($result->EjecutarConsultaXMLResult);
										$a = json_decode(json_encode((array) simplexml_load_string($result->EjecutarConsultaXMLResult->any)),1);
										// print_r($a);die;
										$cantidad_inventario = round($a['NewDataSet']['Resultado']['f_cant_disponible'],2);
										$fuente_datos = 'consumo_ws_siesa';
									} catch (\Exception $sp) {
										Yii::error("Error Consulta partes SIESA ".  $sp, "error", "application.controller.ConsultaModel");
										// echo "<pre>\n Error Consulta informacion alertas \n"; print_r(json_decode( json_encode( $sp ), true )['faultstring']);die('--');

										$data = $this->inventarioDataImportadaSiesa(TRIM($parteMarcas->referencia_alterna), TRIM($parteMarcas->referencia_alterna));
										$cantidad_existente = round($data[0]['cant_existencia'],2);
										$cantidad_inventario = round($data[0]['cant_disponible'],2);
										$ubicacion = $data[0]['ubicacion'];
										$fuente_datos = '0';
									}
								}else{
									$cantidad_inventario = 'ND';
								}
							}
						}

						if($parteMarcas->marca_id && $parteMarcas->activate == 1){
							// $id = 'PM-'.$parteMarcas->id_parte_marca;
							$id = $parteMarcas->id_parte_marca; // Se intento para solucionar planeación masiva
							$referencia_inteligente = TRIM($value->parte->referencia_inteligente);
							$nombre = TRIM($parteMarcas->descripcion_extension);
							$extension = TRIM($parteMarcas->referencia_alterna);
							$unidad_medida = TRIM($value->parte->unidadMedidaCompra->nombre);
						}else{
							if($parteMarcas->activate == 1){
								$id = 'P-'.$value->parte->id_parte;
								$referencia_inteligente = TRIM($value->parte->referencia_inteligente);
								$nombre = TRIM($value->parte->nombre);
								$extension = null;
								$unidad_medida = TRIM($value->parte->unidadMedidaCompra->nombre);
							}
						}

						$array[$id] = [
							'referencia_inteligente' => $referencia_inteligente,
							'nombre' => $referencia_inteligente.' - '.$nombre.' - '.'('.$extension.')',
							'cantidad_inventario' => isset($cantidad_inventario)?$cantidad_inventario:null,
							'cantidad_caracterizacion' => $value->cantidad,
							'cantidad_planeacion' => $value->cantidad,
							'cantidad_programacion' => 0,
							'cantidad_ejecucion' => 0,
							'cantidad_cierre' => 0,
							'aprobado' => 0,
							'fuente_datos' => $fuente_datos,
						];

						$cant_marcas++;
					}
				}

				// SI NO TIENE MARCAS CREADAS O ESTAN INACTIVAS
				if($cant_marcas == 0){
					$array_data[-1] = TRIM($parte['referencia_inteligente']);

					// Si esta activo el WS en administremos
					if(isset(Yii::$app->params['consumo_ws_infomante']) && !empty(Yii::$app->params['consumo_ws_infomante'])){
						if($fuente <> 'masiva_tareas'){
							$parametros = array(
								'id_empresa' => Yii::$app->params['id_empresa_infomante'],
								'bodegas_busqueda' => Yii::$app->params['bodegas_busqueda_repuestos'],
								'cod_tarea' => $array_data,
							);

							// echo "<pre>";print_r($parametros);die;
							$soapURL = Yii::$app->params['consumo_ws_infomante'];
							$header = new \SoapHeader('http://cmd-it.dk/','Auth', Yii::$app->params['auth'], true);
							$client = new \SoapClient($soapURL, array('wsdl_cache' => 0, 'trace' => true, "exceptions" => true, 'cache_wsdl' => WSDL_CACHE_NONE));
							$client->__setSoapHeaders($header);
							$result = json_decode($client->getExistencias($parametros));
							// echo "<pre>result";print_r($result);die;
							if ($result->code == '99') {
								$transaction->rollback();
								Yii::error("Error al crear planeacion INFOMANTE: " . $result->response . ' - Code: ' . $result->code ."Error consumo WS", "error", "application.controller.VehiculoController");
								return json_encode(array('success' => 0, 'msg' => '<label><em class="text-danger">'.$result->response.'</em></label>'));
							}
						}
					}

					$array[$id] = [
						'nombre' => $referencia_inteligente.' - '.$nombre.' - '.'('.$extension.')',
						'cantidad_inventario' => isset($result->cantidad)?$result->cantidad:null,
						'cantidad_caracterizacion' => $value->cantidad,
						'cantidad_planeacion' => $value->cantidad,
						'cantidad_programacion' => 0,
						'cantidad_ejecucion' => 0,
						'cantidad_cierre' => 0,
						'aprobado' => 0,
					];
				}
			}
		}

		return $array;
	}

	public function CargosEmpresa(){
		$query = (new Query())
	        ->select([
	        	'id_cargo' => 'id_cargo',
				'id_area' => 'cargo.id_area',
	        	'nombre' => 'cargo.nombre',
	        ])
	        ->from('empresa')
			->join('INNER JOIN', 'sucursal', 'empresa.id_empresa = sucursal.id_empresa AND sucursal.activate = 1')
			->join('INNER JOIN', 'area', 'area.id_sucursal = sucursal.id_sucursal AND area.activate = 1')
			->join('INNER JOIN', 'cargo', 'cargo.id_area = area.id_area AND cargo.activate = 1')
	        ->andFilterWhere(['=', 'empresa.id_empresa', Yii::$app->user->identity->id_empresa])
	        ->andFilterWhere(['=', 'empresa.activate', 1])
	        ->orderBy('cargo.nombre');
	    return $query->all();
	}

    /*
	* Este metodo se usa consultar el arbol taxonomico de un cargo dado
	* Retorna strind la información de la taxonomia
    */
	public function taxonomiaCargo($id_cargo){
		return'TAXONOMIA CARGOS / '.Yii::$app->db->createCommand('SELECT func_taxonomia_cargos('.$id_cargo.') AS taxonomia')->queryOne()['taxonomia'];
	}

	public function tareas_pendientes($id_tarea=null, $cad_condicion=null){// echo $cad_condicion;die;
		set_time_limit(0);
		ini_set('memory_limit','1024M');

		$cond = '';
        if(!empty($id_tarea))
			$cond = 'AND tar.id_tarea = '.$id_tarea;

		$query = (new Query())
	        ->select([
	        	'id_tarea' => 'tar.id_tarea',
	        	'id_tarea_caracterizada' => 'tar_teo.id_tarea_teorica',
	        	'id_tarea_politica' => 'tar.id_tarea_politica',
				'id_solicitud_trabajo' => "tar.id_solicitud_trabajo",
	        	'id_activo' => 'act.id_activo',
	        	'codigo' => 'TRIM(act.codigo)',
	        	'activo' => 'act.nombre',
				// 'clase_activo' => 'cla_act.nombre',
				'clase_activo' => "(select nombre from clase_activo where id_clase_activo = par_mar.id_clase_activo)",
	        	'accion' => 'acc.nombre',
	        	'fecha_creacion' => 'tar.fecha_creacion',
	        	'complemento' => "upper(tar_teo.complemento)",
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        	'fecha_propuesta' => 'tar.fecha_propuesta',
	        	'fecha_inicio' => 'tar.fecha_inicio',
				'mes' => "MONTH(tar.fecha_inicio)",
				'dia' => "DAY(tar.fecha_inicio)",
				'nombre_dia' => "DATE_FORMAT(tar.fecha_inicio, '%W', 'es_CO')",
	        	'fecha_requerida' => 'tar.fecha_fin',
				'modo_deteccion' => 'tar.modo_deteccion',
				'id_prioridad' => 'pri.id_prioridad',
				'prioridad' => 'pri.nombre',
				'id_sintoma' => 'sin.id_sintoma',
				'sintoma' => 'sin.nombre',
				'id_subproceso' => 'sub.id_subproceso',				
				'subproceso' => 'sub.nombre',
				'id_causa_basica' => 'tar.id_causa_basica',
				// 'causa_basica' => 'cau.nombre',
				'causa_basica' => "(select nombre from causa_basica where id_causa_basica = tar.id_causa_basica)",
				'id_zona_maquina' => 'tar.id_zona_maquina',
				'zona_maquina' => 'zon.nombre',
				'id_responsable' => 'tar.id_responsable',
				'responsable' => "CONCAT(emp.nombre,' ',emp.apellido)",
				'observacion' => 'tar.observacion',
				"tiempo_caracterizacion" => "tar_teo.tiempo_ejecucion",
				'tiempo_solicitud' => 
				"CONCAT(
				  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
				  ,':',
				  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
				)",
				"estado" => "est.nombre",
				'cargo' => 'car.nombre',
				'frecuencia' => "CONCAT(fre.nombre, '(',fre.valor,')')",
				// 'agrupacion_tarea' => 'agrupador_tareas.nombre',
				'agrupacion_tarea' => "(
					SELECT 
						GROUP_CONCAT(agrup.`nombre` ORDER BY `agrup`.`nombre` SEPARATOR '<hr/>') 
					FROM agrupador_tareas AS agrup 
					WHERE FIND_IN_SET(agrup.id_agrupador_tareas, tar_teo.agrupacion_tarea)
				)",
				'id_politica' => 'tar_pol.id_politica',
				'tipo_politica' => 'tip_pol.nombre',
				// 'politica' => 'pol.nombre',
				'politica' => "(select nombre from politica where id_politica = tar.id_politica)",
				'parte' => 'par.nombre',
				'variable_control' => 'var_con.nombre',
				'valor_variable' => 'tar.valor_var_actual',
				'nro_revision' => 'tar.id_alistamiento',
				'motivo_causa_parada' => 'cau_par_tar.nombre',
				'duracion' => 'tar.duracion_parte',
				'tar.id_tarea AS id_tarea_solicitada',
				'id_alistamiento' => 'tar.id_alistamiento',
				'id_generacion_plan_manto' => "tar.id_plan_trabajo",
				'id_tarea_asociada' => "tar.id_tarea_asociada",
	        ])
	        ->from('tarea AS tar')
			->join('INNER JOIN', 'tarea_estado AS tar_est', 'tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1 AND tar_est.id_estado = '.Yii::$app->params['estado_abierto'])
	        ->join('INNER JOIN', 'estado AS est', 'est.id_estado = tar_est.id_estado')
			->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica /*AND tar_pol.id_politica IN (1,3)*/')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND tar_teo.activate = 1')
			->join('LEFT JOIN', 'tarea_teorica_cargo AS tar_teo_car', 'tar_teo_car.id_tarea_teorica = `tar_teo`.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1')
			->join('LEFT JOIN', 'cargo AS car', 'car.id_cargo = tar_teo_car.id_cargo')
			->join('LEFT JOIN', 'tarea_politica_frecuencia AS tar_pol_fre', 'tar_pol_fre.id_tarea_politica = `tar_pol`.id_tarea_politica AND tar_pol_fre.activate = 1')
			->join('LEFT JOIN', 'frecuencia AS fre', 'fre.id_frecuencia = tar_pol_fre.id_frecuencia')
			->join('LEFT JOIN', 'tipo_politica AS tip_pol', 'tip_pol.id_tipo_politica = tar_pol.id_tipo_politica')
			// ->join('INNER JOIN', 'politica AS pol', 'pol.id_politica = `tar_pol`.id_politica')
			->join('LEFT JOIN', 'variable_control AS var_con', 'var_con.id_variable_control = tar.id_variable_control')
			->join('INNER JOIN', 'tiempo AS tie', 'tie.id_tarea = tar.id_tarea AND tie.id_tarea_politica = tar.id_tarea_politica AND tie.activate = 1')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
			// ->JOIN('LEFT JOIN', 'agrupador_tareas', 'agrupador_tareas.id_agrupador_tareas = tar_teo.agrupacion_tarea')
	        ->join('INNER JOIN', 'prioridad AS pri', 'pri.id_prioridad = tar.id_prioridad')
	        ->join('INNER JOIN', 'sintoma AS sin', 'sin.id_sintoma = tar.id_sintoma')
	        ->join('LEFT JOIN', 'subproceso AS sub', 'sub.id_subproceso = tar.id_subproceso')
	        // ->join('INNER JOIN', 'causa_basica AS cau', 'cau.id_causa_basica = tar.id_causa_basica')
	        ->join('INNER JOIN', 'zona_maquina AS zon', 'zon.id_zona_maquina = tar.id_zona_maquina')
	        ->join('LEFT JOIN', 'plan_trabajo AS pla_tra', 'pla_tra.id_plan_trabajo = tar.id_plan_trabajo')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
			->join('LEFT JOIN', 'parte_marca AS par_mar', 'act.id_parte = par_mar.parte_id AND act.id_parte_marca = par_mar.id_parte_marca')
			// ->join('LEFT JOIN', 'clase_activo AS cla_act', 'par_mar.id_clase_activo = cla_act.id_clase_activo')
	        ->join('LEFT JOIN', 'empleado AS emp', 'emp.id_empleado = tar.id_responsable AND act.id_version_pesv = '.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'historial_tarea_solicitud_trabajo AS his_tar_sol_tra', 'his_tar_sol_tra.id_tarea = tar.id_tarea AND his_tar_sol_tra.activate=1')
			->join('LEFT JOIN', 'causa_parada_tarea AS cau_par_tar', 'cau_par_tar.id_causa_parada_tarea = his_tar_sol_tra.id_causa_parada_tarea')
	        ->where("ISNULL(tar.id_solicitud_trabajo) $cond $cad_condicion")
			->orderBy('tar.id_tarea');

		// return $query->all();
 
		$array = [];
		foreach($query->all() AS $key => $value){
			if(Yii::$app->params['tipo_letra'] == 'none')
				$array[$key] = $value;
			if(Yii::$app->params['tipo_letra'] == 'uppercase')
				$array[$key] = array_map('strtoupper', $value);
			if(Yii::$app->params['tipo_letra'] == 'lowercase')
				$array[$key] = array_map('strtolower', $value);
			if(Yii::$app->params['tipo_letra'] == 'capitalize')
				$array[$key] = array_map('ucfirst', array_map('strtolower', $value));
		}
		
		return $array;
	}

	/**
	** @autor jjsolano, arodriguez
	** Consulta listado de partes agregadas a una tarea en su caracterizacion
	** Se usa en ordenes de trabajo (planeacion, ejecucion y cierre), partes.
	**/
	public function tareas_descartadas(){// echo $cad_condicion;die;
		set_time_limit(0);
		ini_set('memory_limit','1024M');

		$query = (new Query())
	        ->select([
	        	'id_tarea' => 'tar.id_tarea',
				'id_solicitud_trabajo' => "tar.id_solicitud_trabajo",
	        	'id_activo' => 'act.id_activo',
	        	'codigo' => 'TRIM(act.codigo)',
	        	'activo' => 'act.nombre',
				'clase_activo' => 'cla_act.nombre',
	        	'accion' => 'acc.nombre',
	        	'fecha_creacion' => 'tar.fecha_creacion',
	        	'complemento' => "upper(tar_teo.complemento)",
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        	'fecha_propuesta' => 'tar.fecha_propuesta',
	        	'fecha_inicio' => 'tar.fecha_inicio',
				'mes' => "MONTH(tar.fecha_inicio)",
				'dia' => "DAY(tar.fecha_inicio)",
				'nombre_dia' => "DATE_FORMAT(tar.fecha_inicio, '%W', 'es_CO')",
	        	'fecha_requerida' => 'tar.fecha_fin',
				'modo_deteccion' => 'tar.modo_deteccion',
				'id_prioridad' => 'pri.id_prioridad',
				'prioridad' => 'pri.nombre',
				'id_sintoma' => 'sin.id_sintoma',
				'sintoma' => 'sin.nombre',
				'id_subproceso' => 'sub.id_subproceso',				
				'subproceso' => 'sub.nombre',
				'id_causa_basica' => 'tar.id_causa_basica',
				'causa_basica' => 'cau.nombre',
				'id_zona_maquina' => 'tar.id_zona_maquina',
				'zona_maquina' => 'zon.nombre',
				'id_responsable' => 'tar.id_responsable',
				'responsable' => "CONCAT(emp.nombre,' ',emp.apellido)",
				'observacion' => 'tar.observacion',
				"tiempo_caracterizacion" => "tar_teo.tiempo_ejecucion",
				'tiempo_solicitud' => 
				"CONCAT(
				  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
				  ,':',
				  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
				)",
				"estado" => "est.nombre",
				'cargo' => 'car.nombre',
				'frecuencia' => "CONCAT(fre.nombre, '(',fre.valor,')')",
				'agrupacion_tarea' => 'tar_teo.agrupacion_tarea',
				'id_politica' => 'tar_pol.id_politica',
				'tipo_politica' => 'tip_pol.nombre',
				// 'politica' => 'pol.nombre',
				'politica' => "(select nombre from politica where id_politica = tar_pol.id_politica)",
				'parte' => 'par.nombre',
				'variable_control' => 'var_con.nombre',
				'valor_variable' => 'tar.valor_var_actual',
				'nro_revision' => 'tar.id_alistamiento',
				'motivo_causa_parada' => 'cau_par_tar.nombre',
				'motivo_descarte' => 'tar_est.observacion',
				'usuario_descarte' => "CONCAT(TRIM(empl_desc.nombre),' ',TRIM(empl_desc.apellido))",
				'fecha_descarte' => 'tar_est.fecha_creacion',
	        ])
	        ->from('tarea AS tar')
			->join('INNER JOIN', 'tarea_estado AS tar_est', 'tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1 AND tar_est.id_estado = '.Yii::$app->params['estado_anulada'])
	        ->join('INNER JOIN', 'estado AS est', 'est.id_estado = tar_est.id_estado')
			->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica /*AND tar_pol.id_politica IN (1,3)*/')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica')
			->join('LEFT JOIN', 'tarea_teorica_cargo AS tar_teo_car', 'tar_teo_car.id_tarea_teorica = `tar_teo`.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1')
			->join('LEFT JOIN', 'cargo AS car', 'car.id_cargo = tar_teo_car.id_cargo')
			->join('LEFT JOIN', 'tarea_politica_frecuencia AS tar_pol_fre', 'tar_pol_fre.id_tarea_politica = `tar_pol`.id_tarea_politica AND tar_pol_fre.activate = 1')
			->join('LEFT JOIN', 'frecuencia AS fre', 'fre.id_frecuencia = tar_pol_fre.id_frecuencia')
			->join('LEFT JOIN', 'tipo_politica AS tip_pol', 'tip_pol.id_tipo_politica = tar_pol.id_tipo_politica')
			// ->join('INNER JOIN', 'politica AS pol', 'pol.id_politica = `tar_pol`.id_politica')
			->join('LEFT JOIN', 'variable_control AS var_con', 'var_con.id_variable_control = tar.id_variable_control')
			->join('INNER JOIN', 'tiempo AS tie', 'tie.id_tarea = tar.id_tarea AND tie.id_tarea_politica = tar.id_tarea_politica AND tie.activate = 1')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
	        ->join('INNER JOIN', 'prioridad AS pri', 'pri.id_prioridad = tar.id_prioridad')
	        ->join('INNER JOIN', 'sintoma AS sin', 'sin.id_sintoma = tar.id_sintoma')
	        ->join('LEFT JOIN', 'subproceso AS sub', 'sub.id_subproceso = tar.id_subproceso')
	        ->join('INNER JOIN', 'causa_basica AS cau', 'cau.id_causa_basica = tar.id_causa_basica')
	        ->join('INNER JOIN', 'zona_maquina AS zon', 'zon.id_zona_maquina = tar.id_zona_maquina')
	        ->join('LEFT JOIN', 'plan_trabajo AS pla_tra', 'pla_tra.id_plan_trabajo = tar.id_plan_trabajo')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
			->join('LEFT JOIN', 'parte_marca AS par_mar', 'act.id_parte = par_mar.parte_id AND act.id_parte_marca = par_mar.id_parte_marca')
			->join('LEFT JOIN', 'clase_activo AS cla_act', 'par_mar.id_clase_activo = cla_act.id_clase_activo')
	        ->join('LEFT JOIN', 'empleado AS emp', 'emp.id_empleado = tar.id_responsable AND act.id_version_pesv = '.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'historial_tarea_solicitud_trabajo AS his_tar_sol_tra', 'his_tar_sol_tra.id_tarea = tar.id_tarea AND his_tar_sol_tra.activate=1')
			->join('LEFT JOIN', 'causa_parada_tarea AS cau_par_tar', 'cau_par_tar.id_causa_parada_tarea = his_tar_sol_tra.id_causa_parada_tarea')
			->join('LEFT JOIN', 'usuario_empleado AS usua_empl_desc', 'usua_empl_desc.id = tar_est.usuario_id')
			->join('LEFT JOIN', 'empleado AS empl_desc', 'empl_desc.id_empleado = usua_empl_desc.id_empleado')
			// ->where("ISNULL(tar.id_solicitud_trabajo)")
			->orderBy('id_tarea');

		// return $query->all();
 
		$array = [];
		foreach($query->all() AS $key => $value){
			if(Yii::$app->params['tipo_letra'] == 'none')
				$array[$key] = $value;
			if(Yii::$app->params['tipo_letra'] == 'uppercase')
				$array[$key] = array_map('strtoupper', $value);
			if(Yii::$app->params['tipo_letra'] == 'lowercase')
				$array[$key] = array_map('strtolower', $value);
			if(Yii::$app->params['tipo_letra'] == 'capitalize')
				$array[$key] = array_map('ucfirst', array_map('strtolower', $value));
		}
		
		return $array;
	}

	public function tareas_pendientes_consulta_admon($cad_condicion = null, $descarga = null){// echo $cad_condicion;die;
		$temporary = "
			DROP TEMPORARY TABLE IF EXISTS temporal_table_estado_operatividad;
			CREATE TEMPORARY TABLE IF NOT EXISTS `temporal_table_estado_operatividad`  (
			  activo_id integer(11) NULL,
			  id_detalle_transaccion integer(11) NULL,
			  nombre varchar(255) NULL,
			  orden integer(11) NULL,
			  INDEX `indice_temporal_table_estado_operatividad`(`activo_id`)
			);

			INSERT INTO temporal_table_estado_operatividad (activo_id, id_detalle_transaccion, nombre, orden)
			SELECT * FROM (
			  SELECT
				contenido_transaccion.activo_id,
				contenido_transaccion.id_detalle_transaccion
				, estado_control_activos.nombre
				, row_number() over (
					PARTITION BY contenido_transaccion.activo_id
					ORDER BY contenido_transaccion.id_detalle_transaccion DESC
				) AS orden 
			  FROM contenido_transaccion
			  INNER JOIN detalle_transaccion ON detalle_transaccion.id_detalle_transaccion = contenido_transaccion.id_detalle_transaccion
			  INNER JOIN estado_control_activos ON estado_control_activos.id_estado_control_activos = detalle_transaccion.id_estado_control_activos
			  WHERE contenido_transaccion.id_tipo_transaccion IN (0,5,6)
			  ORDER BY contenido_transaccion.activo_id, contenido_transaccion.id_detalle_transaccion Desc
			) as estado
			WHERE orden = 1;
		";

		Yii::$app->db->createCommand($temporary)->execute();

		$campo_valor_min_variable = "(CASE WHEN tar.id_variable_control is not null THEN NULL ELSE NULL END)";
		if($descarga == 'S'){
			$campo_valor_min_variable = "
				CASE
					WHEN
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = act.id_activo and id_variable_control = tar.id_variable_control 
							ORDER BY fecha_lectura DESC LIMIT 1
						)
					THEN
						(
							SELECT valor_variable FROM valor_variable_activo WHERE id_activo = act.id_activo and id_variable_control = tar.id_variable_control
							ORDER BY fecha_lectura DESC LIMIT 1
						)
					ELSE
						var_con_act.valor_variable
				END
			";
		}

		$query = (new Query())
	        ->select([
	        	'id_tarea' => 'tar.id_tarea',
	        	'id_tarea_politica' => 'tar.id_tarea_politica',
				'id_solicitud_trabajo' => "tar.id_solicitud_trabajo",
	        	'id_activo' => 'act.id_activo',
	        	'codigo' => 'TRIM(act.codigo)',
	        	// 'activo' => 'act.nombre',
	        	// 'accion' => 'acc.nombre',
	        	// 'complemento' => "upper(tar_teo.complemento)",
				'referencia_inteligente_parte' => 'par.referencia_inteligente',
				'parte' => 'par.nombre',
				'codigo_extension' => 'partmarc.referencia_alterna',
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
				'fecha_creacion' => 'tar.fecha_creacion',
	        	'fecha_propuesta' => 'tar.fecha_propuesta',
	        	'fecha_inicio' => 'tar.fecha_inicio',
	        	'fecha_requerida' => 'tar.fecha_fin',
				'mes_fecha_inicio' => "EXTRACT(month FROM tar.fecha_inicio)",
				'dia_fecha_inicio' => "EXTRACT(day FROM tar.fecha_inicio)",
				'nombre_dia' => "(ELT(WEEKDAY(tar.fecha_inicio) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'))",
				// 'modo_deteccion' => 'tar.modo_deteccion',
				'modo_deteccion' => 'mod_det.nombre',
				// 'id_prioridad' => 'pri.id_prioridad',
				'codigo_prioridad' => 'pri.codigo',
				'prioridad' => 'pri.nombre',
				// 'id_sintoma' => 'sin.id_sintoma',
				'sintoma' => 'sin.nombre',
				// 'id_subproceso' => 'sub.id_subproceso',			
				'codigo_subproceso' => 'sub.codigo',			
				'subproceso' => 'sub.nombre',
				// 'id_causa_basica' => 'tar.id_causa_basica',
				'codigo_causa_basica' => 'cau.codigo',
				'causa_basica' => 'cau.nombre',
				// 'id_zona_maquina' => 'tar.id_zona_maquina',
				'codigo_zona_maquina' => 'zon.codigo',
				'zona_maquina' => 'zon.nombre',
				// 'id_responsable' => 'tar.id_responsable',
				'posible_responsable_daño' => "CONCAT(emp.nombre,' ',emp.apellido)",
				'identificacion_empleado' => 'tec.nro_identificacion',
				'codigo_empleado' => "tec.codigo",
				'empleado' => "CONCAT(tec.nombre,' ',tec.apellido)",
				// 'cargo' => 'car.nombre',
				'tiempo_caracterizacion' => 
				"CONCAT(
				  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
				  ,':',
				  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
				)",
				'tiempo_desplazamiento' => 'tar.tiempo_desplazamiento',				
				'tiempo_planeacion' => 'tar_emp.tiempo_planeacion',
				'tiempo_cierre' => 'tar_emp.tiempo_cierre',
				'cargo' => 'car.nombre',
				'observacion' => 'tar.observacion',
				"codigo_estado" => "est.codigo",
				"estado" => "est.nombre",
				'frecuencia' => "CONCAT(fre.nombre, '(',fre.valor,')')",
				'frecuencia_caracterizada' => "fre.valor",
				'agrupacion_tarea' => 'agrupador_tareas.nombre',
				'tipo_politica' => 'tip_pol.nombre',
				// 'politica' => 'pol.nombre',
				'politica' => "(select nombre from politica where id_politica = tar.id_politica)",
				'valor_variable' => 'tar.valor_var_actual',
				'nro_revision' => 'alis.nro_revision',
				'novedad' => 'alis.novedad',
				'nro_novedad' => 'tar.id_alistamiento',
				'empleado_reporta_novedad' => "CONCAT(rep_nov.nombre,' ',rep_nov.apellido)",
				'observacion_novedad' => "TRIM(alis.instruccion_recibida)",					
				'motivo_causa_parada' => 'cau_par_tar.nombre',
				'Solicitud_infomante' => 'sol_tra.id_solicitud_infomante',
				'id_estructura_arbol' => 'tar_teo.id_estructura_arbol',
				'codigo_responsable' => "resp.codigo",
				'responsable' => "CONCAT(resp.nombre,' ',resp.apellido)",
				'duracion' => 'tar.duracion_parte',
				'porcentaje_duracion' => "ROUND((tar.duracion_parte/fre.valor) * 100, 1)",
				// 'usuario_creador' => "CONCAT(TRIM(emp_cre.nombre),' ',TRIM(emp_cre.apellido))",
				'usuario_creador' => "(
					SELECT 
						CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido))
					FROM usuario_empleado
					INNER JOIN empleado ON empleado.id_empleado = usuario_empleado.id_empleado
					WHERE usuario_empleado.id = tar.usuario_id
				)",
				'id_tarea_solicitada' => "tar.id_tarea",
				'fecha_solicitud_novedad' => "CAST(alis.fecha_reporte AS date)",
				'estado_operatividad' => "temp_tabl_esta_opera.nombre",
				'valor_min_variable' => "$campo_valor_min_variable",
				'rn' => 'ROW_NUMBER() OVER (PARTITION BY tar.id_tarea_politica, tar.id_activo ORDER BY tar.id_tarea ASC, tar.valor_var_actual ASC)'
				/*
				'estado_operatividad' => "(
					SELECT 
						estado_control_activos.nombre
					FROM contenido_transaccion
					INNER JOIN detalle_transaccion ON detalle_transaccion.id_detalle_transaccion = contenido_transaccion.id_detalle_transaccion
					INNER JOIN estado_control_activos ON estado_control_activos.id_estado_control_activos = detalle_transaccion.id_estado_control_activos
					WHERE contenido_transaccion.activo_id = act.id_activo 
					AND contenido_transaccion.id_tipo_transaccion IN (0,5,6)
					ORDER BY contenido_transaccion.id_detalle_transaccion Desc
					LIMIT 1
				)"
				*/
	        ])
	        ->from('tarea AS tar')
			->distinct()
			->join('INNER JOIN', 'tarea_estado AS tar_est', 'tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1 AND tar_est.id_estado <> '.Yii::$app->params['estado_anulada'])
	        ->join('INNER JOIN', 'estado AS est', 'est.id_estado = tar_est.id_estado')
	        // ->join('INNER JOIN', 'usuario_empleado AS usu_emp', 'usu_emp.id = tar.usuario_id')
	        // ->join('INNER JOIN', 'empleado AS emp_cre', 'emp_cre.id_empleado = `usu_emp`.id_empleado')
			->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica /*AND tar_pol.id_politica IN (1,3)*/')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica')
			->join('LEFT JOIN', 'tarea_politica_frecuencia AS tar_pol_fre', 'tar_pol_fre.id_tarea_politica = `tar_pol`.id_tarea_politica AND tar_pol_fre.activate = 1')
			->join('LEFT JOIN', 'frecuencia AS fre', 'fre.id_frecuencia = tar_pol_fre.id_frecuencia')
			->join('LEFT JOIN', 'tipo_politica AS tip_pol', 'tip_pol.id_tipo_politica = tar_pol.id_tipo_politica')
			// ->join('INNER JOIN', 'politica AS pol', 'pol.id_politica = `tar_pol`.id_politica')
			->join('INNER JOIN', 'tiempo AS tie', 'tie.id_tarea = tar.id_tarea AND tie.id_tarea_politica = tar.id_tarea_politica AND tie.activate = 1')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
			->join('LEFT JOIN', 'tarea_parte_marca AS tarpartmarc', 'par.id_parte = tarpartmarc.id_parte AND tarpartmarc.id_tarea = tar.id_tarea AND tarpartmarc.activate = 1 AND tarpartmarc.aprobado = 1')
			->join('LEFT JOIN', 'parte_marca AS partmarc', 'partmarc.id_parte_marca = tarpartmarc.id_parte_marca AND tarpartmarc.id_parte = partmarc.parte_id')
			->JOIN('LEFT JOIN', 'agrupador_tareas', 'agrupador_tareas.id_agrupador_tareas = tar_teo.agrupacion_tarea')
			->join('LEFT JOIN', 'tarea_teorica_cargo AS tar_teo_car', 'tar_teo_car.id_tarea_teorica = `tar_teo`.id_tarea_teorica AND tar_teo_car.orden = 1 AND tar_teo_car.activate = 1')
			->join('LEFT JOIN', 'cargo AS car', 'car.id_cargo = tar_teo_car.id_cargo')
	        ->join('INNER JOIN', 'prioridad AS pri', 'pri.id_prioridad = tar.id_prioridad')
	        ->join('INNER JOIN', 'sintoma AS sin', 'sin.id_sintoma = tar.id_sintoma')
	        ->join('LEFT JOIN', 'subproceso AS sub', 'sub.id_subproceso = tar.id_subproceso')
	        ->join('INNER JOIN', 'causa_basica AS cau', 'cau.id_causa_basica = tar.id_causa_basica')
	        ->join('INNER JOIN', 'zona_maquina AS zon', 'zon.id_zona_maquina = tar.id_zona_maquina')
	        // ->join('LEFT JOIN', 'plan_trabajo AS pla_tra', 'pla_tra.id_plan_trabajo = tar.id_plan_trabajo')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
	        ->join('LEFT JOIN', 'empleado AS emp', 'emp.id_empleado = tar.id_responsable AND act.id_version_pesv = '.Yii::$app->user->identity->id_empresa)
	        ->join('LEFT JOIN', 'tarea_empleado AS tar_emp', 'tar_emp.id_tarea = tar.id_tarea AND tar_emp.activate = 1')
			->join('LEFT JOIN', 'empleado AS tec', 'tec.id_empleado = tar_emp.id_empleado /*AND tec.activate = 1*/')
			// ->join('LEFT JOIN', 'empleado_cargo AS emp_car', 'emp_car.id_empleado = tar_emp.id_empleado')
			// ->join('LEFT JOIN', 'cargo AS car', 'car.id_cargo = emp_car.id_cargo')
	        ->join('LEFT JOIN', 'modo_deteccion AS mod_det', 'tar.modo_deteccion = mod_det.id_modo_deteccion')
	        ->join('LEFT JOIN', 'solicitud_trabajo AS sol_tra', 'tar.id_solicitud_trabajo = sol_tra.id_solicitud_trabajo')
	        ->join('LEFT JOIN', 'alistamiento AS alis', 'alis.id_alistamiento = `tar`.id_alistamiento AND alis.activate = 1')
			->join('LEFT JOIN', 'usuario_empleado AS usu_emp_nov', 'usu_emp_nov.id = alis.usuario_id')
			->join('LEFT JOIN', 'empleado AS rep_nov', 'rep_nov.id_empleado = usu_emp_nov.id_empleado')
			->join('LEFT JOIN', 'empleado AS resp', 'resp.id_empleado = alis.id_empleado_responsable')
			->join('LEFT JOIN', 'historial_tarea_solicitud_trabajo AS his_tar_sol_tra', 'his_tar_sol_tra.id_tarea = tar.id_tarea AND his_tar_sol_tra.activate=1')
			->join('LEFT JOIN', 'causa_parada_tarea AS cau_par_tar', 'cau_par_tar.id_causa_parada_tarea = his_tar_sol_tra.id_causa_parada_tarea')
			->join('LEFT JOIN', 'variable_control_activo AS var_con_act', 'var_con_act.id_activo = act.id_activo AND var_con_act.id_variable_control = tar.id_variable_control AND var_con_act.activate = 1')
			->join('LEFT JOIN', 'temporal_table_estado_operatividad AS temp_tabl_esta_opera', 'temp_tabl_esta_opera.activo_id = tar.id_activo')
	        ->where("tar.activate = 1 $cad_condicion");

		// return $query->all();

		$array = [];$array_taxonomia = [];
		// foreach($query->all() AS $key => $value){
		foreach ($query->each() AS $key => $value) {
			if(Yii::$app->params['tipo_letra'] == 'none')
				$array[$key] = $value;
			if(Yii::$app->params['tipo_letra'] == 'uppercase')
				$array[$key] = array_map('strtoupper', $value);
			if(Yii::$app->params['tipo_letra'] == 'lowercase')
				$array[$key] = array_map('strtolower', $value);
			if(Yii::$app->params['tipo_letra'] == 'capitalize')
				$array[$key] = array_map('ucfirst', array_map('strtolower', $value));


			if($array[$key]['valor_variable'])
				$array[$key]['valor_variable'] = number_format($array[$key]['valor_variable']);

			// $array[$key]['dia_fecha_inicio'] = $value['dia_fecha_creacion'];

			// $duracion = null;
			// $Tarea = Tarea::find()
				// ->select('valor_var_actual')
				// ->where("id_activo=:id_activo AND id_tarea_politica=:id_tarea_politica AND id_tarea<=:id_tarea", [":id_activo" => $array[$key]['id_activo'], 'id_tarea_politica' => $array[$key]['id_tarea_politica'], 'id_tarea' => $value['id_tarea']])
				// ->orderBy('fecha_fin desc')
				// ->limit('2')
			// ->All();
			// foreach($Tarea AS $key1 => $value1){
				// if(!$duracion)
					// $duracion=$value1->valor_var_actual;
				// else
					// $duracion-=$value1->valor_var_actual;
			// }
			
			// if($duracion)
				// $array[$key]['duracion'] = number_format($duracion);
			// else
				// $array[$key]['duracion'] = 0;

			// if(isset($descarga) && $descarga == 'S'){
				// if(!empty($value['id_estructura_arbol'])){
					// $taxonomia = '';$j=1;
					// foreach(array_reverse($this->taxonomiaNodo($value['id_estructura_arbol'])) AS $taxo){
						// // $taxonomia.= $taxo.' / ';
						// $array[$key]['taxonomia-'.$j] = $taxo;
						// $j++;
					// }
					// // $array[$key]['taxonomia'] = $taxonomia;
				// }else{
					// $array[$key]['taxonomia-1'] = null;
				// }
			// }

			if(isset($descarga) && $descarga == 'S'){
				if(!empty($value['id_estructura_arbol'])){
					if(!$array_taxonomia[$value['id_estructura_arbol']]){
						$taxonomia = '';$j=1;$array_taxo_temp = [];
/*
						$taxonomia = $this->taxonomiaNodo($value['id_estructura_arbol']);
						if($taxonomia){
							foreach(array_reverse($taxonomia) AS $taxo){
								// $taxonomia.= $taxo.' / ';
								$array[$key]['taxonomia-'.$j] = $taxo;
								$array_taxo_temp[]['taxonomia-'.$j] = $taxo;
								$j++;
							}
						}
// echo "<pre>array_taxo_temp = ";print_r($array_taxo_temp);
*/
						$TaxonomiaParte = "
							SELECT 
								taxo1.id_estructura_arbol AS id_taxonomia_1, taxo1.nombre AS nombre_taxonomia_1
								, taxo2.id_estructura_arbol AS id_taxonomia_2, taxo2.nombre AS nombre_taxonomia_2
								, taxo3.id_estructura_arbol AS id_taxonomia_3, taxo3.nombre AS nombre_taxonomia_3
								, taxo4.id_estructura_arbol AS id_taxonomia_4, taxo4.nombre AS nombre_taxonomia_4
								, taxo5.id_estructura_arbol AS id_taxonomia_5, taxo5.nombre AS nombre_taxonomia_5
								, taxo6.id_estructura_arbol AS id_taxonomia_6, taxo6.nombre AS nombre_taxonomia_6
								, taxo7.id_estructura_arbol AS id_taxonomia_7, taxo7.nombre AS nombre_taxonomia_7
								, taxo8.id_estructura_arbol AS id_taxonomia_8, taxo8.nombre AS nombre_taxonomia_8
								, taxo9.id_estructura_arbol AS id_taxonomia_9, taxo9.nombre AS nombre_taxonomia_9
								, taxo10.id_estructura_arbol AS id_taxonomia_10, taxo10.nombre AS nombre_taxonomia_10
								, taxo11.id_estructura_arbol AS id_taxonomia_11, taxo11.nombre AS nombre_taxonomia_11
								, taxo12.id_estructura_arbol AS id_taxonomia_12, taxo12.nombre AS nombre_taxonomia_12
								, taxo13.id_estructura_arbol AS id_taxonomia_13, taxo13.nombre AS nombre_taxonomia_13
								, taxo14.id_estructura_arbol AS id_taxonomia_14, taxo14.nombre AS nombre_taxonomia_14
								, taxo15.id_estructura_arbol AS id_taxonomia_15, taxo15.nombre AS nombre_taxonomia_15
								, taxo16.id_estructura_arbol AS id_taxonomia_16, taxo16.nombre AS nombre_taxonomia_16
								, taxo17.id_estructura_arbol AS id_taxonomia_17, taxo17.nombre AS nombre_taxonomia_17
								, taxo18.id_estructura_arbol AS id_taxonomia_18, taxo18.nombre AS nombre_taxonomia_18
								, taxo19.id_estructura_arbol AS id_taxonomia_19, taxo19.nombre AS nombre_taxonomia_19
								, taxo20.id_estructura_arbol AS id_taxonomia_02, taxo20.nombre AS nombre_taxonomia_20
							FROM taxonomia_parte
							LEFT JOIN estructura_arbol AS taxo1 ON taxo1.id_estructura_arbol = taxonomia_parte.id_taxonomia_1
							LEFT JOIN estructura_arbol AS taxo2 ON taxo2.id_estructura_arbol = taxonomia_parte.id_taxonomia_2
							LEFT JOIN estructura_arbol AS taxo3 ON taxo3.id_estructura_arbol = taxonomia_parte.id_taxonomia_3
							LEFT JOIN estructura_arbol AS taxo4 ON taxo4.id_estructura_arbol = taxonomia_parte.id_taxonomia_4
							LEFT JOIN estructura_arbol AS taxo5 ON taxo5.id_estructura_arbol = taxonomia_parte.id_taxonomia_5
							LEFT JOIN estructura_arbol AS taxo6 ON taxo6.id_estructura_arbol = taxonomia_parte.id_taxonomia_6
							LEFT JOIN estructura_arbol AS taxo7 ON taxo7.id_estructura_arbol = taxonomia_parte.id_taxonomia_7
							LEFT JOIN estructura_arbol AS taxo8 ON taxo8.id_estructura_arbol = taxonomia_parte.id_taxonomia_8
							LEFT JOIN estructura_arbol AS taxo9 ON taxo9.id_estructura_arbol = taxonomia_parte.id_taxonomia_9
							LEFT JOIN estructura_arbol AS taxo10 ON taxo10.id_estructura_arbol = taxonomia_parte.id_taxonomia_10
							LEFT JOIN estructura_arbol AS taxo11 ON taxo11.id_estructura_arbol = taxonomia_parte.id_taxonomia_11
							LEFT JOIN estructura_arbol AS taxo12 ON taxo12.id_estructura_arbol = taxonomia_parte.id_taxonomia_12
							LEFT JOIN estructura_arbol AS taxo13 ON taxo13.id_estructura_arbol = taxonomia_parte.id_taxonomia_13
							LEFT JOIN estructura_arbol AS taxo14 ON taxo14.id_estructura_arbol = taxonomia_parte.id_taxonomia_14
							LEFT JOIN estructura_arbol AS taxo15 ON taxo15.id_estructura_arbol = taxonomia_parte.id_taxonomia_15
							LEFT JOIN estructura_arbol AS taxo16 ON taxo16.id_estructura_arbol = taxonomia_parte.id_taxonomia_16
							LEFT JOIN estructura_arbol AS taxo17 ON taxo17.id_estructura_arbol = taxonomia_parte.id_taxonomia_17
							LEFT JOIN estructura_arbol AS taxo18 ON taxo18.id_estructura_arbol = taxonomia_parte.id_taxonomia_18
							LEFT JOIN estructura_arbol AS taxo19 ON taxo19.id_estructura_arbol = taxonomia_parte.id_taxonomia_19
							LEFT JOIN estructura_arbol AS taxo20 ON taxo20.id_estructura_arbol = taxonomia_parte.id_taxonomia_20
							WHERE taxonomia_parte.id_estructura_arbol='".$value['id_estructura_arbol']."'
						";
						// echo "<pre>TaxonomiaParte = ";print_r($TaxonomiaParte);
						foreach (Yii::$app->db->createCommand($TaxonomiaParte)->queryAll() as $idtaxo => $valuetaxo) {
							for($index = 0;$index<20;$index++){
								if($valuetaxo['id_taxonomia_'.($index+1)]){
									$array[$key]['taxonomia-'.($index+1)] = $valuetaxo['nombre_taxonomia_'.($index+1)];
									$array_taxo_temp[$index]['taxonomia-'.($index+1)] = $valuetaxo['nombre_taxonomia_'.($index+1)];
								}
							}
						}

						// $array[$key]['taxonomia'] = $taxonomia;
						$array_taxonomia[$value['id_estructura_arbol']] = $array_taxo_temp;
					}else{
						$j=1;
						foreach($array_taxonomia[$value['id_estructura_arbol']] AS $taxo){
							$array[$key]['taxonomia-'.$j] = $taxo['taxonomia-'.$j];
							$j++;
						}
					}
				}else{
					$array[$key]['taxonomia-1'] = null;
				}
			}

			$array[$key]['nro_taxonomias'] = $array[$key]['nro_taxonomias'] < $j ? ($j-1) : $array[$key]['nro_taxonomias'];

			$this->lista_nodos_taxonomia = [];
		}

		$drop_temp = "DROP TEMPORARY TABLE IF EXISTS temporal_table_estado_operatividad;";
		Yii::$app->db->createCommand($drop_temp)->execute();

		// echo "<pre>";print_r($array); die;

		return $array;
	}

	public function solicitudes_pendientes($param_busqueda=null){
		// echo"<pre>";print_r($param_busqueda); die;
		$cond = '';
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_solicitud_trabajo')
					$key = 'sol_tra.'.$key;
				if($key == 'id_activo')
					$key = 'tar.'.$key;
				if($key == 'id_causa_basica')
					$key = 'cau.'.$key;
				if($key == 'id_sintoma')
					$key = 'sin.'.$key;
				if($key == 'id_zona_maquina')
					$key = 'zon.'.$key;
				if($key == 'id_prioridad')
					$key = 'pri.'.$key;
				if($key == 'fecha_creacion')
					$key = 'CAST(sol_tra.'.$key.' AS date)';
				if($key == 'observacion')
					$key = 'tar.'.$key;
				if($key == 'id_tarea_politica')
					$key = 'tar_pol.'.$key;
				if($key == 'id_tipo_activo')
					$key = 'tipoactivo.'.$key;
				if($key == 'id_area')
					$key = 'sol_tra.'.$key;

				if($value && $key != 'origen'){
					if($key == 'fecha_entrega' && $param_busqueda['fecha_final']){
						$cond.= "(fecha_entrega between '".$param_busqueda['fecha_entrega']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}

					if($key == 'fecha_entrega' && !$param_busqueda['fecha_final']){
						$cond.= $key ." = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_entrega']){
						$cond.= $key ." = '".$value."' AND ";
					}

					if($key != 'fecha_entrega' && $key != 'fecha_final')
						$cond.= $key ." = '".$value."' AND ";
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "tar.id_alistamiento IS NOT NULL AND tar.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "tar.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');

		$query = (new Query())
	        ->select([
				'id_solicitud_trabajo' => 'sol_tra.id_solicitud_trabajo',
				'fecha_creacion' => 'CAST(sol_tra.fecha_creacion AS date)',
				'estado' => "estado.nombre",
				'fecha_entrega' => 'sol_tra.fecha_entrega',
				'observacion' => 'sol_tra.observacion',
	        ])
	        ->from('solicitud_trabajo AS sol_tra')
	        ->join('INNER JOIN', 'tarea AS tar', 'sol_tra.id_solicitud_trabajo = tar.id_solicitud_trabajo AND tar.activate=1')
			->join('INNER JOIN', '(
						SELECT activo.id_activo, activo.id_tipo_activo FROM activo 
						INNER JOIN tipo_activo ON activo.id_tipo_activo = tipo_activo.id_tipo_activo
						WHERE activo.activate = 1 AND tipo_activo.activate = 1
					) AS tipoactivo ON tipoactivo.id_activo = tar.id_activo
				')
	        // ->join('INNER JOIN', '(
						// SELECT ultimo_estado.id_solicitud_trabajo, est.id_estado, est.nombre FROM (
						// SELECT id_solicitud_trabajo, MAX(fecha_creacion) AS fecha_creacion 
						// FROM solicitud_trabajo_estado WHERE activate = 1 
						// GROUP BY 1
						// ) AS ultimo_estado
						// INNER JOIN solicitud_trabajo_estado AS tar_est ON ultimo_estado.id_solicitud_trabajo = tar_est.id_solicitud_trabajo  AND ultimo_estado.fecha_creacion = tar_est.fecha_creacion
						// INNER JOIN estado AS est ON est.id_estado = tar_est.id_estado
				// ) AS estado ON estado.id_solicitud_trabajo = tar.id_solicitud_trabajo AND estado.id_solicitud_trabajo = sol_tra.id_solicitud_trabajo')
			->join('INNER JOIN', 'solicitud_trabajo_estado AS sol_est', 'sol_est.id_solicitud_trabajo = sol_tra.id_solicitud_trabajo AND sol_est.activate = 1')	
			->join('INNER JOIN', 'estado', 'estado.id_estado = sol_est.id_estado')
	        ->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica /*AND tar_pol.id_politica IN (1,3)*/')	
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica')	
	        ->join('INNER JOIN', 'prioridad AS pri', 'pri.id_prioridad = tar.id_prioridad')
	        ->join('INNER JOIN', 'sintoma AS sin', 'sin.id_sintoma = tar.id_sintoma')
	        ->join('INNER JOIN', 'causa_basica AS cau', 'cau.id_causa_basica = tar.id_causa_basica')
	        ->join('INNER JOIN', 'zona_maquina AS zon', 'zon.id_zona_maquina = tar.id_zona_maquina')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
	        ->where("ISNULL(tar.id_orden_trabajo) AND sol_tra.activate = 1 $cond")
	        ->groupBy('sol_tra.id_solicitud_trabajo');
	    return $query->all();
	}

	/**
	** Consulta tareas con su respectivo activo de solicitud de trabajo
	**/
	public function tareasSolicitud($SolicitudTrabajo, $modulo = null){
		$cond_estado = '';
		if($modulo <> 'cierre')
			$cond_estado = ' AND tar_est.id_estado <> '.Yii::$app->params['estado_cierre'];
		
		$query = (new Query())
	        ->select([
	        	'activo' => 'act.codigo',
	        	'id_tarea' => 'tar.id_tarea',
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        	'nro_ejecuciones' => 'tar_pol.ejecuciones',
	        	'tiempo_ejecucion' => "CONCAT(tie.dias * 24 + tie.horas,':',tie.minutos)",
	        ])
	        ->from('tarea AS tar')
	        ->join('INNER JOIN', 'tarea_estado AS tar_est', 'tar.id_tarea= tar_est.id_tarea AND tar_est.activate = 1'. $cond_estado)
	        ->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica /*AND tar_pol.activate = 1*/')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica /*AND tar_teo.activate = 1*/')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
			->join('INNER JOIN', 'tiempo AS tie', 'tie.id_tarea = tar.id_tarea AND tie.id_tarea_politica = tar.id_tarea_politica AND tie.activate = 1')
			->andFilterWhere(['=', 'tar.id_solicitud_trabajo', $SolicitudTrabajo])
			->orFilterWhere(['=', 'tar.id_orden_trabajo', $SolicitudTrabajo])
	        ->andFilterWhere(['=', 'tar.activate', 1])
	        ->groupBy('tar.id_tarea, tarea');
	    return $query->all();
	}	

	/**
	** Consulta listado de ordenes en todos los estados menos cerradas y ejecucion
	** Se crea un metodo diferente de cierre por la cantidad de ots que pueda generar la consulta.
	**/
	public function lista_ordenes_trabajo_planeacion($param_busqueda=null, $permisos=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);// die;
		$cond = '';
		$cond_estado = null;
		$cond_tipo_activo = null;
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_solicitud_trabajo'){
					$key = 'tarea.id_orden_trabajo';
				}

				if($key == 'id_activo'){
					$key = 'activo.'.$key;
				}

				if($value && $key == 'id_tipo_activo'){
					$cond_tipo_activo = " AND (
						  SELECT 
							CASE WHEN COUNT(DISTINCT id_tipo_activo) >= 1 THEN 1 ELSE 0 END
						  FROM tarea AS tar
						  INNER JOIN activo ON activo.id_activo = tar.id_activo AND activo.id_tipo_activo IN ($value)
						  WHERE tar.id_orden_trabajo = tarea.id_orden_trabajo
						) = 1";
				}

				if($key == 'id_estado'){
					$key = 'ord_tra_est.'.$key;
				}

				if($key == 'id_clasificacion'){
					$key = 'tarea_teorica.'.$key;
				}

				if($value && $key != 'origen' && $key != 'id_tipo_activo'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(tarea.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(tarea.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'orden_trabajo.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'orden_trabajo.observacion'){
						$cond.= $key ." IN (".$value.") AND ";
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "tarea.id_alistamiento IS NOT NULL AND tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !=''){
			$cond = "AND ".trim($cond, 'AND ');
		}

// echo 'cond_activo=> '.$cond_activo;
// echo 'cond=> '.$cond;

		$sql = "
			WITH ots AS (
				SELECT
					tarea.id_orden_trabajo
					, CASE WHEN COUNT(DISTINCT tarea_politica.id_politica) = 1 THEN (SELECT nombre FROM politica WHERE id_politica = tarea_politica.id_politica) ELSE 'VARIOS' END AS politica_manto
					, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) ELSE 'VARIOS' END AS nombre_activo
					, CASE WHEN COUNT(tarea.id_tarea) = 1 THEN tarea_politica.id_tarea_teorica ELSE -1 END AS id_tarea_teorica
					, estado.id_estado
					, estado.nombre AS estado
					, orden_trabajo.observacion
					, CASE WHEN COUNT(DISTINCT tarea.id_variable_control) = 1 THEN variable_control.nombre ELSE 'VARIOS' END AS variable_control
					, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN tarea.valor_var_actual ELSE 'VARIOS' END AS valor_variable
					, min(tarea.fecha_inicio) AS fecha_inicio
					, max(tarea.fecha_fin) AS fecha_fin
				FROM tarea
				INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
				INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
				INNER JOIN activo ON activo.id_activo = tarea.id_activo
				INNER JOIN orden_trabajo_estado AS ord_tra_est ON tarea.id_orden_trabajo = ord_tra_est.id_orden_trabajo 
					AND ord_tra_est.activate = 1 AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre']." $cond_estado
				INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado  
				INNER JOIN orden_trabajo ON orden_trabajo.id_orden_trabajo = tarea.id_orden_trabajo AND orden_trabajo.activate = 1 AND orden_trabajo.id_area = $id_area
				INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL 
				$cond
				$cond_tipo_activo
				GROUP BY 1
			)

			SELECT
				ots.id_orden_trabajo
				, ots.politica_manto
				, ots.nombre_activo
				, (
					CASE
					WHEN TRIM(accion.nombre) IS NULL THEN 'VARIOS'
					ELSE CONCAT(TRIM(accion.nombre),' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END)
					END
				) AS tarea
				, ots.id_estado
				, ots.estado
				, ots.observacion
				, ots.variable_control
				, ots.valor_variable
				, ots.fecha_inicio
				, ots.fecha_fin
			FROM ots
			LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = ots.id_tarea_teorica
			LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento 
			ORDER BY ots.id_orden_trabajo
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}
/*
	public function lista_ordenes_trabajo_planeacion($param_busqueda=null, $permisos=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);die;
		$cond = '';$cond_ot = '';$cond_ot_tarea = '';$cond_activo = '';$cond_tipo_activo = '';$cond_fechas = '';$cond_estado = '';
		$join_tipo_activo = '';
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_orden_trabajo')
					$key = 'ots.'.$key;
				if($key == 'id_solicitud_trabajo'){
					$key = 'ots.id_orden_trabajo';
				}
				if($key == 'id_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_causa_basica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_sintoma')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_zona_maquina')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_prioridad')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_tarea_politica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'observacion')
					$key = 'ots.'.$key;
				if($key == 'id_tipo_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_clasificacion')
					$key = 'tareas.'.$key;

				if($value && $key != 'origen'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(fechas.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
						$cond_fechas.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(ots.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(ots.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'ots.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'ots.observacion'){
						$cond.= $key ." IN (".$value.") AND ";
						if($key == 'ots.id_orden_trabajo'){
							$cond_ot.= ' AND ord_tra.id_orden_trabajo IN ('.$value.')';
							$cond_ot_tarea.= ' AND tarea.id_orden_trabajo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_activo'){
							$cond_activo.= ' AND tarea.id_activo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_tipo_activo'){
							$join_tipo_activo.= 'INNER JOIN activo ON activo.id_activo = tarea.id_activo';
							$cond_tipo_activo.= ' AND activo.id_tipo_activo IN ('.$value.')';
						}

						if($key == 'id_estado'){
							$cond_estado.= "AND ord_tra_est.id_estado = ".$value;
						}	
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "detalle_tarea.id_alistamiento IS NOT NULL AND detalle_tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "detalle_tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');

		if($cond_fechas !='')
			$cond_fechas = "AND ".trim($cond_fechas, 'AND ');

		$sql = "
			SELECT DISTINCT
				ots.id_orden_trabajo,
				politicas.politica_manto,
				activos.nombre_activo,
				tareas.tarea,
				ots.estado,
				ots.observacion,
				variable_control.variable_control,
				valor_variable.valor_variable,
				-- ots.fecha_inicio,
				-- ots.fecha_fin
				fechas.fecha_inicio,
				fechas.fecha_fin
			FROM 
			(
				SELECT
					ord_tra.id_orden_trabajo,
					ord_tra_est.id_estado,
					estado.nombre AS estado,
					ord_tra.observacion,
					ord_tra_est.fecha_inicio,
					ord_tra_est.fecha_fin,
					ord_tra.fecha_creacion
				FROM orden_trabajo AS ord_tra
				INNER JOIN orden_trabajo_estado AS ord_tra_est ON ord_tra.id_orden_trabajo = ord_tra_est.id_orden_trabajo 
					AND ord_tra_est.activate = 1 AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre']." $cond_estado
				INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado
				WHERE ord_tra.activate = 1 AND ord_tra.id_area = $id_area
				$cond_ot
			) AS ots
			LEFT JOIN (
				SELECT id_orden_trabajo,
					min(tarea.fecha_inicio) AS fecha_inicio,
					max(tarea.fecha_fin) AS fecha_fin
				FROM tarea 
				$join_tipo_activo
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
				GROUP BY id_orden_trabajo
			) AS fechas ON fechas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
				  id_orden_trabajo, 
				  case when count(id_orden_trabajo) = 1 then nombre_activo else 'VARIOS' end AS nombre_activo,
				  count(id_orden_trabajo) AS nro_activos
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tarea.id_activo,
						CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) AS nombre_activo
					FROM tarea
					INNER JOIN activo ON activo.id_activo = tarea.id_activo
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, tarea.id_activo
				) AS activos
				GROUP BY 1
			) AS activos ON activos.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo, 
					id_clasificacion,
					case when count(id_orden_trabajo) = 1 then tarea else 'VARIOS' end AS tarea,
					count(id_orden_trabajo) AS nro_tareas
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tar_teo.id_tarea_teorica,
						tar_teo.id_clasificacion,
						tar_pol.id_tarea_politica,
						CONCAT(TRIM(accion.nombre),' ',CASE WHEN tar_teo.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(comp.nombre) END) AS tarea
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica AS tar_teo ON tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica
					INNER JOIN accion ON accion.id_accion = tar_teo.id_accion
					LEFT JOIN parte ON parte.id_parte = tar_teo.id_parte
					LEFT JOIN complemento AS comp ON comp.id_complemento = tar_teo.id_complemento 
					$join_tipo_activo
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
				) AS tareas
				GROUP BY 1
			) AS tareas ON tareas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo,
					case when count(id_orden_trabajo) = 1 then politica else 'VARIOS' end AS politica_manto,
					count(id_orden_trabajo) AS nro_politicas
				  FROM(
					SELECT 
						tarea.id_orden_trabajo, 
						politica.nombre as politica 
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN politica ON politica.id_politica = tar_pol.id_politica
					$join_tipo_activo
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY id_orden_trabajo, politica.nombre
				  ) AS politicas
				  GROUP BY 1
			) AS politicas ON politicas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then variable_control else 'VARIOS' end AS variable_control,
					count(id_orden_trabajo) AS nro_variable_control
				FROM(
					SELECT 
						id_orden_trabajo, variable_control.nombre as variable_control 
					FROM tarea 
					INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
					$join_tipo_activo
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY id_orden_trabajo, variable_control.nombre
				) AS var
				GROUP BY 1
			) AS variable_control ON variable_control.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then valor_var_actual else 'VARIOS' end AS valor_variable,
					count(valor_var_actual) AS nro_valor_variable
				  FROM(
					SELECT 
						id_orden_trabajo, valor_var_actual 
					FROM tarea
					$join_tipo_activo
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY id_orden_trabajo, valor_var_actual
				  ) AS var
				  GROUP BY 1
			) AS valor_variable ON valor_variable.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo,
					tarea.id_tarea_politica,
					tarea.id_variable_control,
					tarea.valor_var_actual AS valor_variable,
					tarea.id_activo,
					activo.id_tipo_activo,
					tarea.fecha_inicio,
					tarea.fecha_fin,
					tarea.id_prioridad,
					tarea.id_sintoma,
					tarea.id_causa_basica,
					tarea.id_zona_maquina,
					tarea.id_alistamiento,
					tarea.id_responsable
				FROM tarea
				INNER JOIN activo ON activo.id_activo = tarea.id_activo
				INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado <> ".Yii::$app->params['estado_cierre']." AND tarea_estado.activate = 1
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
			) AS detalle_tarea ON detalle_tarea.id_orden_trabajo = ots.id_orden_trabajo
			WHERE 1=1 $cond	
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}
*/

	/**
	** Consulta listado de ordenes en estado ejecución
	** Se crea un metodo diferente de cierre por la cantidad de ots que pueda generar la consulta.
	**/
	public function lista_ordenes_trabajo_ejecucion($param_busqueda=null, $permisos=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);die;
		$cond = '';
		$cond_estado = null;
		$cond_tipo_activo = null;
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_solicitud_trabajo'){
					$key = 'tarea.id_orden_trabajo';
				}

				if($key == 'id_activo'){
					$key = 'activo.'.$key;
				}

				if($value && $key == 'id_tipo_activo'){
					$cond_tipo_activo = " AND (
						  SELECT 
							CASE WHEN COUNT(DISTINCT id_tipo_activo) >= 1 THEN 1 ELSE 0 END
						  FROM tarea AS tar
						  INNER JOIN activo ON activo.id_activo = tar.id_activo AND activo.id_tipo_activo IN ($value)
						  WHERE tar.id_orden_trabajo = tarea.id_orden_trabajo
						) = 1";
				}

				if($key == 'id_estado'){
					$key = 'ord_tra_est.'.$key;
				}

				if($key == 'id_clasificacion'){
					$key = 'tarea_teorica.'.$key;
				}

				if($value && $key != 'origen' && $key != 'id_tipo_activo'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(tarea.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(tarea.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'orden_trabajo.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'orden_trabajo.observacion'){
						$cond.= $key ." IN (".$value.") AND ";
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "tarea.id_alistamiento IS NOT NULL AND tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !=''){
			$cond = "AND ".trim($cond, 'AND ');
		}

		// $cond_aprobacion = "AND tarea_empleado.id_empleado = ".Yii::$app->user->identity->empleado_id;
		// // Si tiene permiso de aprobación muestra todas la ordenes em ejecución
		// if($permisos[15]){
			// $cond_aprobacion = "";
		// }

		$cond_empleado_ejecutor = " AND tarea_empleado.id_empleado = ".Yii::$app->user->identity->empleado_id;;
		if($permisos[40]){
			$cond_empleado_ejecutor = "";
		}

		// Si el usuario logeado es peoveedor. Solo muestra las ots en la cuales esta involucrado
		$cond_empleado_ejecutor = '';
		if(Yii::$app->user->identity->id_proveedor){
			$cond_empleado_ejecutor = " 
			INNER JOIN tarea_empleado on tarea_empleado.id_tarea = tarea.id_tarea and tarea_empleado.activate = 1
				AND tarea_empleado.id_empleado = ".Yii::$app->user->identity->empleado_id;
		}

		$sql = "
			WITH ots AS (
				SELECT
					tarea.id_orden_trabajo
					, CASE WHEN COUNT(DISTINCT tarea_politica.id_politica) = 1 THEN (SELECT nombre FROM politica WHERE id_politica = tarea_politica.id_politica) ELSE 'VARIOS' END AS politica_manto
					, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) ELSE 'VARIOS' END AS nombre_activo
					, CASE WHEN COUNT(tarea.id_tarea) = 1 THEN tarea_politica.id_tarea_teorica ELSE -1 END AS id_tarea_teorica
					, estado.id_estado
					, estado.nombre AS estado
					, orden_trabajo.observacion
					, CASE WHEN COUNT(DISTINCT tarea.id_variable_control) = 1 THEN variable_control.nombre ELSE 'VARIOS' END AS variable_control
					, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN tarea.valor_var_actual ELSE 'VARIOS' END AS valor_variable
					, min(tarea.fecha_inicio) AS fecha_inicio
					, max(tarea.fecha_fin) AS fecha_fin
				FROM tarea
				INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
				INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
				INNER JOIN activo ON activo.id_activo = tarea.id_activo
				INNER JOIN orden_trabajo_estado AS ord_tra_est ON tarea.id_orden_trabajo = ord_tra_est.id_orden_trabajo 
					AND ord_tra_est.activate = 1 AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre']." $cond_estado
				INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado  
				INNER JOIN orden_trabajo ON orden_trabajo.id_orden_trabajo = tarea.id_orden_trabajo AND orden_trabajo.activate = 1 AND orden_trabajo.id_area = $id_area
				INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control

					$cond_empleado_ejecutor

				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL 
				$cond
				$cond_tipo_activo
				GROUP BY 1
			)

			SELECT
				ots.id_orden_trabajo
				, ots.politica_manto
				, ots.nombre_activo
				, (
					CASE
					WHEN TRIM(accion.nombre) IS NULL THEN 'VARIOS'
					ELSE CONCAT(TRIM(accion.nombre),' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END)
					END
				) AS tarea
				, ots.id_estado
				, ots.estado
				, ots.observacion
				, ots.variable_control
				, ots.valor_variable
				, ots.fecha_inicio
				, ots.fecha_fin
			FROM ots
			LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = ots.id_tarea_teorica
			LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento 
			ORDER BY ots.id_orden_trabajo
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}

	/**
	** Consulta listado de ordenes en todos los estados
	** Se crea un metodo diferente de planeacion por la cantidad de ots que pueda generar la consulta.
	**/
	public function lista_ordenes_trabajo_cierre($param_busqueda=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);// die;
		$cond = '';
		$cond_estado = null;
		$cond_tipo_activo = null;
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_solicitud_trabajo'){
					$key = 'orden_trabajo.id_orden_trabajo';
				}

				if($key == 'id_activo'){
					$key = 'activo.'.$key;
				}

				if($value && $key == 'id_tipo_activo'){
					$cond_tipo_activo = " AND (
						  SELECT 
							CASE WHEN COUNT(DISTINCT id_tipo_activo) >= 1 THEN 1 ELSE 0 END
						  FROM tarea AS tar
						  INNER JOIN activo ON activo.id_activo = tar.id_activo AND activo.id_tipo_activo IN ($value)
						  WHERE tar.id_orden_trabajo = tarea.id_orden_trabajo
						) = 1";
				}

				if($key == 'id_estado'){
					$key = 'ord_tra_est.'.$key;

					if(!$value){
						$cond_estado = "AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre'];
					}else{
						$cond_estado = "AND ord_tra_est.id_estado = ".$value;
					}
				}

				if($key == 'id_clasificacion'){
					$key = 'tarea_teorica.'.$key;
				}

				if($value && $key != 'origen' && $key != 'id_tipo_activo'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(tarea.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(tarea.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'orden_trabajo.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'orden_trabajo.observacion'){
						$cond.= $key ." IN (".$value.") AND ";
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "tarea.id_alistamiento IS NOT NULL AND tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');


// echo 'cond=> '.$cond;die;

		// Validar para que solo muestre ordenes de compra en caso que el usuario sea proveedor
		$cond_proveedor = '';$cond_proveedor_ord = '';
		if(Yii::$app->user->identity->proveedor){
			$cond_proveedor = 'AND id_proveedor = '.Yii::$app->user->identity->proveedor;
			$cond_proveedor_ord = 'AND ord_par.orden_trabajo_id = listado_ordenes_trabajo.id_orden_trabajo';
		}

		// Si la consulta se realiza desde OT CERRADAS
		if($param_busqueda['id_estado'] == Yii::$app->params['estado_cierre']){
			$with = "
				WITH ots AS (
					SELECT
						orden_trabajo.id_orden_trabajo
						, CASE WHEN COUNT(DISTINCT tarea_politica.id_politica) = 1 THEN (SELECT nombre FROM politica WHERE id_politica = tarea_politica.id_politica) ELSE 'VARIOS' END AS politica_manto
						, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) ELSE 'VARIOS' END AS nombre_activo
						, CASE WHEN COUNT(tarea.id_tarea) = 1 THEN tarea_politica.id_tarea_teorica ELSE -1 END AS id_tarea_teorica
						, estado.id_estado
						, estado.nombre AS estado
						, orden_trabajo.observacion
						, CASE WHEN COUNT(DISTINCT tarea.id_variable_control) = 1 THEN variable_control.nombre ELSE 'VARIOS' END AS variable_control
						, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN tarea.valor_var_actual ELSE 'VARIOS' END AS valor_variable
						, min(tarea.fecha_inicio) AS fecha_inicio
						, max(tarea.fecha_fin) AS fecha_fin
					FROM orden_trabajo
					INNER JOIN orden_trabajo_estado AS ord_tra_est ON orden_trabajo.id_orden_trabajo = ord_tra_est.id_orden_trabajo AND ord_tra_est.activate = 1 $cond_estado
					INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado
					LEFT JOIN tarea ON orden_trabajo.id_orden_trabajo = tarea.id_orden_trabajo AND tarea.activate = 1
					LEFT JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					LEFT JOIN activo ON activo.id_activo = tarea.id_activo
					LEFT JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
					WHERE orden_trabajo.activate = 1 AND orden_trabajo.id_area = $id_area
						$cond
					GROUP BY 1
				)
			";
		}else{
			$with = "
				WITH ots AS (
					SELECT
						tarea.id_orden_trabajo
						, CASE WHEN COUNT(DISTINCT tarea_politica.id_politica) = 1 THEN (SELECT nombre FROM politica WHERE id_politica = tarea_politica.id_politica) ELSE 'VARIOS' END AS politica_manto
						, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) ELSE 'VARIOS' END AS nombre_activo
						, CASE WHEN COUNT(tarea.id_tarea) = 1 THEN tarea_politica.id_tarea_teorica ELSE -1 END AS id_tarea_teorica
						, estado.id_estado
						, estado.nombre AS estado
						, orden_trabajo.observacion
						, CASE WHEN COUNT(DISTINCT tarea.id_variable_control) = 1 THEN variable_control.nombre ELSE 'VARIOS' END AS variable_control
						, CASE WHEN COUNT(DISTINCT tarea.id_activo) = 1 THEN tarea.valor_var_actual ELSE 'VARIOS' END AS valor_variable
						, min(tarea.fecha_inicio) AS fecha_inicio
						, max(tarea.fecha_fin) AS fecha_fin
					FROM tarea
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					INNER JOIN activo ON activo.id_activo = tarea.id_activo
					INNER JOIN orden_trabajo_estado AS ord_tra_est ON tarea.id_orden_trabajo = ord_tra_est.id_orden_trabajo AND ord_tra_est.activate = 1 $cond_estado
					INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado  
					INNER JOIN orden_trabajo ON orden_trabajo.id_orden_trabajo = tarea.id_orden_trabajo AND orden_trabajo.activate = 1 AND orden_trabajo.id_area = $id_area
					INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL 
					$cond
					$cond_tipo_activo
					GROUP BY 1
				)
			";
		}

		$sql = "
			$with

			SELECT
				ots.id_orden_trabajo
				, ots.politica_manto
				, ots.nombre_activo
				, (
					CASE
					WHEN TRIM(accion.nombre) IS NULL THEN 'VARIOS'
					ELSE CONCAT(TRIM(accion.nombre),' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END)
					END
				) AS tarea
				, ots.id_estado
				, ots.estado
				, ots.observacion
				, ots.variable_control
				, ots.valor_variable
				, ots.fecha_inicio
				, ots.fecha_fin
			FROM ots
			LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = ots.id_tarea_teorica
			LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento 
			ORDER BY ots.id_orden_trabajo
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}
/*
	public function lista_ordenes_trabajo_cierre($param_busqueda=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);die;
		$cond = '';$cond_estado = null;$cond_ot = '';$cond_ot_tarea = '';$cond_activo = '';$cond_tipo_activo = '';$cond_fechas = '';
		$join_estado_cerrada = '';
		$join_tipo_activo = '';
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_orden_trabajo')
					$key = 'ots.'.$key;
				if($key == 'id_solicitud_trabajo'){
					$key = 'ots.id_orden_trabajo';
				}
				if($key == 'id_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_causa_basica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_sintoma')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_zona_maquina')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_prioridad')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_tarea_politica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'observacion')
					$key = 'ots.'.$key;
				if($key == 'id_tipo_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_clasificacion')
					$key = 'tareas.'.$key;

				if($key == 'id_estado'){
					if(!$value){
						$cond_estado = "AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre'];
					}else{
						$key = 'ots.'.$key;
						$cond_estado = "AND ord_tra_est.id_estado = ".$value;
					}

					if($value == Yii::$app->params['estado_cierre']){
						$join_estado_cerrada = 'INNER JOIN orden_trabajo_estado AS ord_tra_est ON tarea.id_orden_trabajo = ord_tra_est.id_orden_trabajo AND ord_tra_est.id_estado = '.Yii::$app->params['estado_cierre'];
					}
				}

				if($value && $key != 'origen'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(fechas.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
						$cond_fechas.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(ots.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(ots.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'ots.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'ots.observacion'){
						$cond.= $key ." IN (".$value.") AND ";

						if($key == 'ots.id_orden_trabajo'){
							$cond_ot.= ' AND ord_tra.id_orden_trabajo IN ('.$value.')';
							$cond_ot_tarea.= ' AND tarea.id_orden_trabajo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_activo'){
							$cond_activo.= ' AND tarea.id_activo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_tipo_activo'){
							$join_tipo_activo.= 'INNER JOIN activo ON activo.id_activo = tarea.id_activo';
							$cond_tipo_activo.= ' AND activo.id_tipo_activo IN ('.$value.')';
						}
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "detalle_tarea.id_alistamiento IS NOT NULL AND detalle_tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "detalle_tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');

		if($cond_fechas !='')
			$cond_fechas = "AND ".trim($cond_fechas, 'AND ');

		// Validar para que solo muestre ordenes de compra en caso que el usuario sea proveedor
		$cond_proveedor = '';$cond_proveedor_ord = '';
		if(Yii::$app->user->identity->proveedor){
			$cond_proveedor = 'AND id_proveedor = '.Yii::$app->user->identity->proveedor;
			$cond_proveedor_ord = 'AND ord_par.orden_trabajo_id = listado_ordenes_trabajo.id_orden_trabajo';
		}

		$sql = "
			SELECT DISTINCT
				ots.id_orden_trabajo,
				politicas.politica_manto,
				activos.nombre_activo,
				tareas.tarea,
				ots.estado,
				ots.observacion,
				variable_control.variable_control,
				valor_variable.valor_variable,
				-- ots.fecha_inicio,
				-- ots.fecha_fin
				fechas.fecha_inicio,
				fechas.fecha_fin
			FROM 
			(
				SELECT
					ord_tra.id_orden_trabajo,
					ord_tra_est.id_estado,
					estado.nombre AS estado,
					ord_tra.observacion,
					ord_tra_est.fecha_inicio,
					ord_tra_est.fecha_fin,
					ord_tra.fecha_creacion
				FROM orden_trabajo AS ord_tra
				INNER JOIN orden_trabajo_estado AS ord_tra_est ON ord_tra.id_orden_trabajo = ord_tra_est.id_orden_trabajo 
					AND ord_tra_est.activate = 1 $cond_estado
				INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado
				WHERE ord_tra.activate = 1 AND ord_tra.id_area = $id_area
				$cond_ot
			) AS ots
			LEFT JOIN (
				SELECT 
					tarea.id_orden_trabajo,
					min(tarea.fecha_inicio) AS fecha_inicio,
					max(tarea.fecha_fin) AS fecha_fin
				FROM tarea 
				$join_tipo_activo
				$join_estado_cerrada
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
				GROUP BY tarea.id_orden_trabajo
			) AS fechas ON fechas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
				  id_orden_trabajo, 
				  case when count(id_orden_trabajo) = 1 then nombre_activo else 'VARIOS' end AS nombre_activo,
				  count(id_orden_trabajo) AS nro_activos
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tarea.id_activo,
						CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) AS nombre_activo
					FROM tarea
					INNER JOIN activo ON activo.id_activo = tarea.id_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, tarea.id_activo
				) AS activos
				GROUP BY 1
			) AS activos ON activos.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo,
					id_clasificacion,
					case when count(id_orden_trabajo) = 1 then tarea else 'VARIOS' end AS tarea,
					count(id_orden_trabajo) AS nro_tareas
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tar_teo.id_tarea_teorica,
						tar_teo.id_clasificacion,
						tar_pol.id_tarea_politica,
						CONCAT(TRIM(accion.nombre),' ',CASE WHEN tar_teo.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(comp.nombre) END) AS tarea
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica AS tar_teo ON tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica
					INNER JOIN accion ON accion.id_accion = tar_teo.id_accion
					LEFT JOIN parte ON parte.id_parte = tar_teo.id_parte
					LEFT JOIN complemento AS comp ON comp.id_complemento = tar_teo.id_complemento 
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
				) AS tareas
				GROUP BY 1
			) AS tareas ON tareas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo,
					case when count(id_orden_trabajo) = 1 then politica else 'VARIOS' end AS politica_manto,
					count(id_orden_trabajo) AS nro_politicas
				  FROM(
					SELECT 
						tarea.id_orden_trabajo, 
						politica.nombre as politica 
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN politica ON politica.id_politica = tar_pol.id_politica
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, politica.nombre
				  ) AS politicas
				  GROUP BY 1
			) AS politicas ON politicas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then variable_control else 'VARIOS' end AS variable_control,
					count(id_orden_trabajo) AS nro_variable_control
				FROM(
					SELECT 
						tarea.id_orden_trabajo, variable_control.nombre as variable_control 
					FROM tarea 
					INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, variable_control.nombre
				) AS var
				GROUP BY 1
			) AS variable_control ON variable_control.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then valor_var_actual else 'VARIOS' end AS valor_variable,
					count(valor_var_actual) AS nro_valor_variable
				  FROM(
					SELECT 
						tarea.id_orden_trabajo, valor_var_actual 
					FROM tarea
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, valor_var_actual
				  ) AS var
				  GROUP BY 1
			) AS valor_variable ON valor_variable.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					tarea.id_orden_trabajo,
					tarea.id_tarea_politica,
					tarea.id_variable_control,
					tarea.valor_var_actual AS valor_variable,
					tarea.id_activo,
					activo.id_tipo_activo,
					tarea.fecha_inicio,
					tarea.fecha_fin,
					tarea.id_prioridad,
					tarea.id_sintoma,
					tarea.id_causa_basica,
					tarea.id_zona_maquina,
					tarea.id_alistamiento,
					tarea.id_responsable
				FROM tarea
				INNER JOIN activo ON activo.id_activo = tarea.id_activo
				INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1
				$join_estado_cerrada
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
			) AS detalle_tarea ON detalle_tarea.id_orden_trabajo = ots.id_orden_trabajo
			WHERE 1=1 $cond
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}
*/

	/**
	** Consulta tareas con stop and go de solicitud de trabajo
	** Se usae gestion de mantenimiento ejecucion
	**/
	public function detalleTareasSolicitud($SolicitudTrabajo, $empleado_no_aprobados = null, $idtarea=null, $proceso=null, $permisos=null){
		$cond_aprobados = ' AND tarea_empleado.aprobado = 1';
		if($empleado_no_aprobados == 'S'){
			$cond_aprobados = '';
		}

		$cond_tarea = '';
		if($idtarea == 'S'){
			$cond_tarea = ' AND tarea.id_tarea = '.$idtarea;
		}

		$permisos = json_decode($permisos, true );
		if($proceso == 'ejecucion' && !$permisos[40]){
			$cond_tarea = ' AND tarea_empleado.id_empleado = '.Yii::$app->user->identity->empleado_id;
		}

		date_default_timezone_set('America/Bogota');
		$sql = "
			SELECT 
				tarea.id_orden_trabajo,
				tarea.id_tarea AS id_tarea_generada,
				tarea_teorica.id_tarea_teorica,
				tarea.id_tarea_politica,
				CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS tarea,
				activo.id_activo,
  			    activo.placa,
  			    activo.codigo,
  			    activo.nombre AS nombre_activo,
				tarea.id_prioridad,
				tarea.id_sintoma,
				tarea.id_causa_basica,
				tarea.id_zona_maquina,
				tarea.fecha_inicio,
				tarea.fecha_fin,
				tarea.id_alistamiento,
				tarea_empleado.id_empleado,
				CONCAT(empleado.nombre,' ',empleado.apellido) AS nombre_empleado,
				tarea_empleado.tiempo_ejecucion,
				tarea_empleado.aprobado,
				tarea.id_responsable,
				tar_est.id_estado AS estado_tarea,
  				CONCAT(tie.horas+(tie.minutos/60)) AS tiempo_tarea,
				aprobado,
				documento.nombre AS plan_trabajo
			FROM tarea
			LEFT JOIN activo ON tarea.id_activo = activo.id_activo
			INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tarea.id_tarea AND tar_est.activate = 1 
			INNER JOIN tarea_politica on tarea_politica.id_tarea_politica = tarea.id_tarea_politica
			INNER JOIN tarea_teorica ON tarea_politica.id_tarea_teorica = tarea_teorica.id_tarea_teorica
	        INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			-- LEFT JOIN plan_trabajo ON tarea.id_plan_trabajo = plan_trabajo.id_plan_trabajo
			LEFT JOIN tarea_empleado ON tarea_empleado.id_tarea = tarea.id_tarea and tarea_empleado.activate = 1 $cond_aprobados
			LEFT JOIN empleado ON empleado.id_empleado = tarea_empleado.id_empleado
			LEFT JOIN tiempo AS tie ON tie.id_tarea = tarea.id_tarea AND tarea.id_tarea_politica = tie.id_tarea_politica AND tie.activate = 1
			LEFT JOIN tarea_ejecucion ON tarea_ejecucion.id_tarea = tarea.id_tarea AND tarea_ejecucion.activate = 1
			LEFT JOIN documento ON documento.id_tarea_teorica = tarea_teorica.id_tarea_teorica AND documento.activate = 1
			WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IN (".$SolicitudTrabajo.") $cond_tarea
			ORDER BY 5
		";
		// echo "<pre>";print_r($sql);die;
		$array_data_tareas = [];
		foreach(Yii::$app->db->createCommand($sql)->queryAll() as $key => $value) {
			 // echo "\n---->".$value['id_tarea_generada']."\n";

			// Obtener información de ejecucion para resumen tareas.
			$array_data_parada = [];
			$array_tiempos = [];$i=0;$j=0;
			$suma_horas = 0;
			// if($value['id_empleado']){
				$paradas_tarea = "
					SELECT 
						id_causa_parada_tarea, 
						id_empleado 
					FROM tarea_ejecucion
					INNER JOIN causa_parada_tarea_tarea ON tarea_ejecucion.id_tarea_ejecucion = causa_parada_tarea_tarea.id_tarea_ejecucion
					WHERE 
						tarea_ejecucion.id_tarea_politica = ".$value['id_tarea_politica']."
						AND tarea_ejecucion.id_orden_trabajo = ".$value['id_orden_trabajo']."
						AND tarea_ejecucion.activate = 1
						-- AND id_empleado = ".$value['id_empleado']."
					ORDER BY causa_parada_tarea_tarea.fecha_creacion
					DESC LIMIT 1
				";
				foreach (Yii::$app->db->createCommand($paradas_tarea)->queryAll() as $id_cpt => $cpt) {
					$array_data_parada = $cpt;
				}

				// tiempo registrado por el empleado
				$paradas_tarea = "
					SELECT 
						id_causa_parada_tarea, 
						id_empleado, 
						causa_parada_tarea_tarea.fecha_creacion
					FROM causa_parada_tarea_tarea
					INNER JOIN tarea_ejecucion ON tarea_ejecucion.id_tarea_ejecucion = causa_parada_tarea_tarea.id_tarea_ejecucion
					WHERE 
						id_tarea = ".$value['id_tarea_generada']." 
						AND tarea_ejecucion.id_orden_trabajo = ".$value['id_orden_trabajo']."
						-- AND id_empleado = ".$value['id_empleado']." AND activate = 1
					ORDER BY fecha_creacion
				";
				foreach (Yii::$app->db->createCommand($paradas_tarea)->queryAll() as $id_cpt => $cpt) {
					if($cpt['id_causa_parada_tarea'] == Yii::$app->params["causa_parada_tarea_inicializada"]){
						$j=0;
						$i++;
					}
					$array_tiempos[$i][$j++] = $cpt['fecha_creacion'];
				}
				
				foreach ($array_tiempos AS $tiempos){
					$datetime1 = date_create($tiempos[0]);
					$datetime2 = date_create(($tiempos[1])?$tiempos[1]:date('Y-m-d H:i:s'));
					$interval = $datetime1->diff($datetime2);
					$suma_horas+= ($interval->days*24) + $interval->h + ($interval->i / 60) + ($interval->s / 3600);
				}
			// }

			$array_data_doc = [];
			$documentos = "
			SELECT 
				CONCAT('/uploads/alistamiento/',doc.nombre) AS nombre
			FROM tarea AS tar
			INNER JOIN alistamiento AS alis ON tar.id_alistamiento = alis.id_alistamiento AND alis.activate = 1
			INNER JOIN documento AS doc ON alis.id_alistamiento = doc.id_alistamiento AND doc.activate = 1
			WHERE tar.id_tarea = ". $value['id_tarea_generada'];
			foreach (Yii::$app->db->createCommand($documentos)->queryAll() as $id => $docum) {
				$array_data_doc[] = $docum;
			}

			$array_data_tareas[$value['id_orden_trabajo']][$value['id_tarea_generada'].'<||>'.$value['tarea'].'<||>'.$value['id_tarea_politica'].'<||>'.$value['id_tarea_teorica']][$value['id_empleado']] = [
				'id_empleado' => $value['id_empleado'],
				'nombre_empleado' => $value['nombre_empleado'],
				'tiempo_ejecucion' => !empty($value['tiempo_ejecucion'])?$value['tiempo_ejecucion']:$value['tiempo_tarea'],
				'aprobado' => $value['aprobado'],
				'plan_trabajo' => $value['plan_trabajo'],
				'infoKms' => (new Consultas)->variablesVehiculosEmpresa($value['placa'], null, $value['id_activo']),
				'estado_tarea' => $value['estado_tarea'],
				'paradas_tarea' => $array_data_parada,
				'tiempo_usado' => (string)round($suma_horas, 2),
				'codigo_activo' => $value['codigo'],
				'nombre_activo' => $value['nombre_activo'],
				// 'evidencias' => $this->evidenciasTarea($value['id_tarea_generada']),
			];
		}

		return $array_data_tareas;
	}

	/**
	** Consulta listado de soportes agregados a una tarea en su respectiva solicitud
	**/
	function soportesTarea($id_tarea){
		$array_data_doc = [];
		$documentos = "
		SELECT 
			CONCAT('/uploads/alistamiento/',doc.nombre) AS nombre
		FROM tarea AS tar
		INNER JOIN alistamiento AS alis ON tar.id_alistamiento = alis.id_alistamiento AND alis.activate = 1
		INNER JOIN documento AS doc ON alis.id_alistamiento = doc.id_alistamiento AND doc.activate = 1
		WHERE tar.id_tarea = ". $id_tarea;
		foreach (Yii::$app->db->createCommand($documentos)->queryAll() as $id => $docum) {
			$array_data_doc[] = $docum;
		}
		return $array_data_doc;
	}

	/**
	** Consulta listado de evidencias agregadas a una tarea en el cierre
	**/
	function evidenciasTareaOrden($id_tarea){
		$array_data_doc = [];
		$documentos = "
		SELECT
			doc.id_documento,
			doc.nombre
		FROM documento AS doc
		WHERE (tipo = 21 OR tipo IS NULL) AND doc.activate = 1 AND doc.id_tarea= ". $id_tarea;
		foreach (Yii::$app->db->createCommand($documentos)->queryAll() as $id => $docum) {
			$array_data_doc[$docum['id_documento']] = $docum['nombre'];
		}
		return $array_data_doc;
	}

	/**
	** Consulta listado de evidencias agregadas a una orden de trabajo en el cierre
	**/
	function evidenciasOrden($id_orden_trabajo){
		$array_data_doc = [];
		$documentos = "
		SELECT
			doc.id_documento,
			doc.nombre
		FROM documento AS doc
		WHERE (tipo = 21 OR tipo IS NULL) AND doc.activate = 1 AND doc.id_orden = ". $id_orden_trabajo;
		foreach (Yii::$app->db->createCommand($documentos)->queryAll() as $id => $docum) {
			$array_data_doc[$docum['id_documento']] = $docum['nombre'];
		}
		return $array_data_doc;
	}

	/**
	** Consulta caracterizacion de una tarea politica dada
	**/
	function informacionCaracterizacionTareapolitica($id_tarea_politica){
		$array_data = [];
		$query = "
			SELECT
			  tar_teo.id_tarea_teorica
			  , CONCAT(TRIM(acc.nombre),' ',(CASE WHEN tar_teo.id_parte IS NOT NULL THEN TRIM(par.nombre) ELSE TRIM(com.nombre) END)) AS tarea
			  , tar_teo.tiempo_ejecucion AS tiempo_caracterizacion
			  , pol.nombre AS politica_mantenimiento
			  , tar_teo.tiempo_desplazamiento
			  , tip_pol.nombre AS tipo_politica
			  , tar_teo.agrupacion_tarea
			  , CASE WHEN sis_med.nombre IS NULL THEN '' ELSE sis_med.nombre END AS frecuencia
			  , CASE WHEN fre.valor IS NULL THEN '' ELSE fre.valor END AS valor_frecuencia
			  , pla_tra_tar.nombre AS plan_trabajo
			  , CONCAT('/uploads/tareas/',doc.nombre) AS archivo_plan_trabajo
			FROM 
			tarea_politica AS tar_pol
			INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica AND tar_teo.activate = 1
			LEFT JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion
			LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
			LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento
			LEFT JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
			LEFT JOIN tipo_politica AS tip_pol ON tip_pol.id_tipo_politica = tar_pol.id_tipo_politica
			LEFT JOIN tarea_politica_frecuencia AS tar_pol_fre ON tar_pol_fre.id_tarea_politica = tar_pol.id_tarea_politica AND tar_pol_fre.activate = 1
			LEFT JOIN frecuencia AS fre ON fre.id_frecuencia = tar_pol_fre.id_frecuencia
			LEFT JOIN sistema_medida AS sis_med ON sis_med.id_sistema_medida = fre.id_sistema_medida
			LEFT JOIN plan_trabajo_tarea_tarea_teorica AS pla_tra_tar_tar_teo ON pla_tra_tar_tar_teo.id_tarea_teorica = tar_teo.id_tarea_teorica
			LEFT JOIN plan_trabajo_tarea AS pla_tra_tar ON pla_tra_tar.id_plan_trabajo_tarea = pla_tra_tar_tar_teo.id_plan_trabajo_tarea
			LEFT JOIN documento AS doc ON doc.id_plan_trabajo_tarea = pla_tra_tar.id_plan_trabajo_tarea AND doc.activate = 1
			WHERE tar_pol.id_tarea_politica = '". $id_tarea_politica."'";
		foreach (Yii::$app->db->createCommand($query)->queryAll() AS $value) {
			$array_data_partes = [];
			$query_partes = "
				SELECT 
				  CONCAT(par.referencia_inteligente, ' - ',par.nombre, '-(' ,par_mar.referencia_alterna,')') AS parte
				  , par_mar.id_parte_marca
				  , par_tar_teo.cantidad
				FROM parte_tarea_teorica AS par_tar_teo
				INNER JOIN parte AS par ON par.id_parte = par_tar_teo.id_parte
				INNER JOIN parte_marca AS par_mar ON par_mar.id_parte_marca = par_tar_teo.id_parte_marca 
				  AND par_mar.activate = 1
				WHERE par_tar_teo.activate = 1 AND par_tar_teo.id_tarea_teorica = ".$value['id_tarea_teorica'];
			foreach (Yii::$app->db->createCommand($query_partes)->queryAll() AS $valuepartes) {
				$array_data_partes[$valuepartes['id_parte_marca']] = $valuepartes;
			}

			$array_data_herramientas = [];
			$query_herramientas = "
				SELECT
					her_tar_teo.id_tarea_teorica,
					her.id_herramienta,
					her.nombre AS herramienta
				FROM herramienta_tarea_teorica AS her_tar_teo
				INNER JOIN herramienta AS her ON her.id_herramienta = her_tar_teo.id_herramienta
				WHERE her_tar_teo.activate = 1 AND her_tar_teo.id_tarea_teorica = ".$value['id_tarea_teorica'];
			$array_data_herramientas = [];
			foreach (Yii::$app->db->createCommand($query_herramientas)->queryAll() AS $valueherramientas) {
				$array_data_herramientas[$valueherramientas['id_herramienta']] = $valueherramientas;
			}

			$array_data[$value['id_tarea_teorica']] = [
				'detalle_tarea' => [
					'tarea' => $value['tarea'],
					'tiempo_caracterizacion' => $value['tiempo_caracterizacion'],
					'politica_mantenimiento' => $value['politica_mantenimiento'],
					'tiempo_desplazamiento' => $value['tiempo_desplazamiento'],
					'tipo_politica' => $value['tipo_politica'],
					'agrupacion_tarea' => $value['agrupacion_tarea'],
					'frecuencia' => $value['frecuencia'],
					'valor_frecuencia' => $value['valor_frecuencia'],
					'plan_trabajo' => $value['plan_trabajo'],
					'archivo_plan_trabajo' => $value['archivo_plan_trabajo'],
				],
				'partes' => $array_data_partes,
				'herramientas' => $array_data_herramientas,
			];
		}

		// echo "<pre>";print_r($array_data);
		return $array_data;
	}

	/**
	** Consulta listado de herramientas agregadas a una tarea en su caracterizacion
	**/
	function ListaherramientasTareaTeorica($id_tarea_teorica){
		$herramientas = HerramientaTareaTeorica::find()
			->where("id_tarea_teorica=:id_tarea_teorica AND activate=:activate", [":id_tarea_teorica" => $id_tarea_teorica, "activate" => 1])
		->All();
		$array = [];
		foreach ($herramientas as $key => $value) {
			$array[$value['id_herramienta']] = [
				'id_herramienta' => $value['id_herramienta'],
				'id_tarea_teorica' => $value['id_tarea_teorica'],
				'nombre' => trim($value->herramienta['nombre']),
				'cantidad_caracterizacion' => 1,
				'cantidad_planeacion' => 0,
				'cantidad_programacion' => 0,
				'cantidad_ejecucion' => 0,
				'cantidad_cierre' => 0,				
				'aprobado' => 0,
			];
		}
		return $array;
	}

	/**
	* Se consulta el detalle de la tarea
	* Se recibe el id de la tarea
	* Se retorna un array con todo el detalle de la tarea consultada
	**/
	public function detalleTarea($idTarea = 0){
		$tarea = "
			SELECT
				tar_pol.id_tarea_politica,
				tar_teo.id_tarea_teorica,
				tar.id_tarea,
				tar.id_activo,
				cal_rep.id_calidad_repuesto,
				emp.id_empleado,
				CASE WHEN tar_emp.tiempo_ejecucion IS NULL THEN 
				  (SELECT 
				  CONCAT(
						  (CASE WHEN (tiempo.dias * 24 + tiempo.horas) < 9 THEN CONCAT('0',tiempo.dias * 24 + tiempo.horas) ELSE tiempo.dias * 24 + tiempo.horas END)
						  ,':',
						  (CASE WHEN tiempo.minutos < 9 THEN CONCAT('0',tiempo.minutos) ELSE tiempo.minutos END)
						)
				  FROM tiempo where id_tarea = tar.id_tarea AND activate = 1) 
				ELSE
				  (SELECT 
				  CONCAT(
				  (CASE WHEN CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',1) AS integer) < 9 THEN CONCAT('0',CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',1) AS integer)) ELSE CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',1) as integer) END)
				  ,':',
				  (CASE WHEN CAST((CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',-1) AS integer) /100)*60 AS integer) < 9 THEN CONCAT('0',CAST((CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',-1) AS integer) /100)*60 AS integer)) ELSE CAST((CAST(SUBSTRING_INDEX(tar_emp.tiempo_ejecucion,'.',-1) AS integer) /100)*60 AS integer) END)
				  )
				  FROM tiempo where id_tarea = tar.id_tarea AND activate = 1)
				END tiempo_ejecucion
			FROM tarea AS tar
			INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
			INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica
			INNER JOIN activo AS act ON tar.id_activo = act.id_activo
			INNER JOIN calidad_repuesto AS cal_rep ON act.id_calidad_repuesto = cal_rep.id_calidad_repuesto
			LEFT JOIN tarea_empleado AS tar_emp ON tar.id_tarea = tar_emp.id_tarea AND tar_emp.activate = 1
			LEFT JOIN empleado AS emp ON emp.id_empleado = tar_emp.id_empleado AND emp.activate = 1
			WHERE tar.id_tarea = $idTarea
		";
		return Yii::$app->db->createCommand($tarea)->queryAll();
	}

	/**
	* se consulta todas la ordenes pendientes 
	* Se usa en el modulo movimientos de activos
	**/
	public function lista_general_ordenes_trabajo($id_activo=null){
		$join = "";$cond_activo = "";$campo_activo = "";
		if($id_activo){
			$activo = Activo::findOne(['id_activo' => $id_activo]);
			$ids = $this->hijosNodo($arbol = 'ACTIVO', $id_estructura_arbol = $activo['id_estructura_arbol']);
			$join = "
				INNER JOIN activo ON activo.id_activo = tarea.id_activo AND activo.activate = 1
				INNER JOIN estructura_arbol ON estructura_arbol.id_estructura_arbol = activo.id_estructura_arbol AND estructura_arbol.activate = 1 AND activo.id_estructura_arbol IN (".$ids['ids'].")
			";
			$cond_activo = " AND tarea.id_activo = ".$id_activo;
			$campo_activo = ', activo.codigo AS codigo_activo';
		}

		$query = "
			SELECT 
				tarea.id_activo, tarea.id_orden_trabajo, tarea.id_tarea, tarea.observacion, 
				CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS complemento, 
				tarea.observacion, tarea.id_tarea_politica, tarea_politica.id_politica,
				estado.nombre AS estado_orden_trabajo
				$campo_activo
			FROM tarea
			$join
			INNER JOIN tarea_estado on tarea_estado.id_tarea = tarea.id_tarea and tarea_estado.activate = 1 and tarea_estado.id_estado NOT IN (".Yii::$app->params['estado_cierre'].",".Yii::$app->params['estado_anulada'].")
			INNER JOIN estado ON estado.id_estado = tarea_estado.id_estado
			INNER JOIN orden_trabajo on tarea.id_orden_trabajo = orden_trabajo.id_orden_trabajo
			INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
			INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
			INNER JOIN accion ON tarea_teorica.id_accion = accion.id_accion
			LEFT JOIN parte ON tarea_teorica.id_parte = parte.id_parte
			LEFT JOIN complemento ON tarea_teorica.id_complemento = complemento.id_complemento
			WHERE tarea.activate = 1 and orden_trabajo.activate = 1 $cond_activo
			ORDER BY tarea.id_orden_trabajo desc
		"; 
		$array = [];
		foreach (Yii::$app->db->createCommand($query)->queryAll() as $key => $value) {
			$array[$value['id_orden_trabajo']]['id_tarea'][$value['id_tarea']] = $value['complemento']." (".$value['observacion'].")";
			$array[$value['id_orden_trabajo']]['id_tarea_politica'][$value['id_tarea']] = $value['id_tarea_politica'];
			$array[$value['id_orden_trabajo']]['id_activo'] = $value['id_activo'];
			$array[$value['id_orden_trabajo']]['politica_manto'] = $value['id_politica'];
			$array[$value['id_orden_trabajo']]['estado_orden_trabajo'] = $value['estado_orden_trabajo'];
			$array[$value['id_orden_trabajo']]['codigo_activo'] = $value['codigo_activo'];
		}
		
		return $array;	
		
	}

	public function ordenes_trabajo_manto_externo($id_activo = 0){
		$query = (new Query())
	        ->select([
	        	'id_solicitud_trabajo' => 'ots.id_solicitud_trabajo',
	        ])
	        ->from('orden_trabajo_estado AS ord_tra_est')
	        ->join('INNER JOIN', '(
				  select id_orden_trabajo, max(fecha_creacion) AS fecha_creacion
				  from orden_trabajo_estado 
				  where activate = 1
				  GROUP BY 1
	        	) AS ult_reg_ots ON ord_tra_est.id_orden_trabajo = ult_reg_ots.id_orden_trabajo AND
	        						ord_tra_est.fecha_creacion = ult_reg_ots.fecha_creacion
	        ')
	        ->join('INNER JOIN', '(
				  select id_orden_trabajo, id_solicitud_trabajo
				  from tarea 
				  where id_activo = '.$id_activo.' AND tarea.id_orden_trabajo IS NOT NULL GROUP BY 1
				) AS ots on ord_tra_est.id_orden_trabajo = ots.id_orden_trabajo
	        ')
	        ->andFilterWhere(['IN', 'ord_tra_est.id_estado', [1,2,3,4,5]])
	        ->orderBy('ots.id_solicitud_trabajo');
	    return $query->all();
	}

	public function tareas_realizadas_activo($id_activo){
		$query = (new Query())
			->distinct()
	        ->select([
				'id_tarea' => "tar.id_tarea",
				'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))",
	        	'fecha_realizada' => 'tar.fecha_fin',
	        	'observacion' => 'tar.observacion',
	        	'politica' => 'pol.nombre',
	        	'orden_trabajo' => "tar.id_orden_trabajo",
	        ])
	        ->from('tarea AS tar')
	        ->join('INNER JOIN', 'tarea_politica AS tar_pol', 'tar_pol.id_tarea_politica = tar.id_tarea_politica')
	        ->join('INNER JOIN', 'tarea_teorica AS tar_teo', 'tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica')
	        ->join('INNER JOIN', 'politica AS pol', 'tar_pol.id_politica = pol.id_politica')
	        ->join('INNER JOIN', 'accion AS acc', 'acc.id_accion = tar_teo.id_accion')
			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = tar_teo.id_parte')
			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
	        ->join('INNER JOIN', 'orden_trabajo AS ord_tra', 'tar.id_orden_trabajo = ord_tra.id_orden_trabajo')
	        ->join('INNER JOIN', 'orden_trabajo_estado AS ord_tra_esta', 'ord_tra_esta.id_orden_trabajo = ord_tra.id_orden_trabajo AND ord_tra_esta.id_estado = 7')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
	        ->andFilterWhere(['=', 'tar.id_activo', $id_activo])
	        ->orderBy('tar.fecha_fin');
	    return $query->all();
	}

    /**
	** Se Consulta las ordenes ya cerradas
    **/
    public function lista_ordenes_cerradas($param_busqueda=null, $id_area){
		// echo "<pre>";print_r($param_busqueda);die;
		$cond = '';$cond_estado = null;$cond_ot = '';$cond_ot_tarea = '';$cond_activo = '';$cond_tipo_activo = '';$cond_fechas = '';
		$join_estado_cerrada = '';
		$join_tipo_activo = '';
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_orden_trabajo')
					$key = 'ots.'.$key;
				if($key == 'id_solicitud_trabajo'){
					$key = 'ots.id_orden_trabajo';
				}
				if($key == 'id_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_causa_basica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_sintoma')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_zona_maquina')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_prioridad')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_tarea_politica')
					$key = 'detalle_tarea.'.$key;
				if($key == 'observacion')
					$key = 'ots.'.$key;
				if($key == 'id_tipo_activo')
					$key = 'detalle_tarea.'.$key;
				if($key == 'id_clasificacion')
					$key = 'tareas.'.$key;

				if($key == 'id_estado'){
					if(!$value){
						$cond_estado = "AND ord_tra_est.id_estado <> ".Yii::$app->params['estado_cierre'];
					}else{
						$key = 'ots.'.$key;
						$cond_estado = "AND ord_tra_est.id_estado = ".$value;
					}

					if($value == Yii::$app->params['estado_cierre']){
						$join_estado_cerrada = 'INNER JOIN orden_trabajo_estado AS ord_tra_est ON tarea.id_orden_trabajo = ord_tra_est.id_orden_trabajo AND ord_tra_est.id_estado = '.Yii::$app->params['estado_cierre'];
					}
				}

				if($value && $key != 'origen'){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(CAST(fechas.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
						$cond_fechas.= "(CAST(tarea.fecha_inicio AS date) between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}
					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "CAST(ots.$key AS date) = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "CAST(ots.fecha_fin AS date) = '".$value."' AND ";
					}

					if($key == 'ots.observacion')
						$cond.= $key ." LIKE '%".trim($value)."%' AND ";

					if($key != 'fecha_inicio' && $key != 'fecha_final' && $key != 'ots.observacion'){
						$cond.= $key ." IN (".$value.") AND ";

						if($key == 'ots.id_orden_trabajo'){
							$cond_ot.= ' AND ord_tra.id_orden_trabajo IN ('.$value.')';
							$cond_ot_tarea.= ' AND tarea.id_orden_trabajo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_activo'){
							$cond_activo.= ' AND tarea.id_activo IN ('.$value.')';
						}

						if($key == 'detalle_tarea.id_tipo_activo'){
							$join_tipo_activo.= 'INNER JOIN activo ON activo.id_activo = tarea.id_activo';
							$cond_tipo_activo.= ' AND activo.id_tipo_activo IN ('.$value.')';
						}
					}
				}

				if($key == 'origen'){
					if($param_busqueda['origen'] == 2)
						$cond.= "detalle_tarea.id_alistamiento IS NOT NULL AND detalle_tarea.id_alistamiento <> 0";
					if($param_busqueda['origen'] == 1)
						$cond.= "detalle_tarea.id_alistamiento IS NULL";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');

		if($cond_fechas !='')
			$cond_fechas = "AND ".trim($cond_fechas, 'AND ');

		// Validar para que solo muestre ordenes de compra en caso que el usuario sea proveedor
		$cond_proveedor = '';$cond_proveedor_ord = '';
		if(Yii::$app->user->identity->proveedor){
			$cond_proveedor = 'AND id_proveedor = '.Yii::$app->user->identity->proveedor;
			$cond_proveedor_ord = 'AND ord_par.orden_trabajo_id = listado_ordenes_trabajo.id_orden_trabajo';
		}

		$sql = "
			SELECT DISTINCT
				ots.id_orden_trabajo,
				politicas.politica_manto,
				activos.nombre_activo,
				tareas.tarea,
				ots.estado,
				ots.observacion,
				variable_control.variable_control,
				valor_variable.valor_variable,
				-- ots.fecha_inicio,
				-- ots.fecha_fin
				fechas.fecha_inicio,
				fechas.fecha_fin
			FROM 
			(
				SELECT
					ord_tra.id_orden_trabajo,
					ord_tra_est.id_estado,
					estado.nombre AS estado,
					ord_tra.observacion,
					ord_tra_est.fecha_inicio,
					ord_tra_est.fecha_fin,
					ord_tra.fecha_creacion
				FROM orden_trabajo AS ord_tra
				INNER JOIN orden_trabajo_estado AS ord_tra_est ON ord_tra.id_orden_trabajo = ord_tra_est.id_orden_trabajo 
					AND ord_tra_est.activate = 1 $cond_estado
				INNER JOIN estado ON estado.id_estado = ord_tra_est.id_estado
				WHERE ord_tra.activate = 1 AND ord_tra.id_area = $id_area
				$cond_ot
			) AS ots
			LEFT JOIN (
				SELECT 
					tarea.id_orden_trabajo,
					min(tarea.fecha_inicio) AS fecha_inicio,
					max(tarea.fecha_fin) AS fecha_fin
				FROM tarea 
				$join_tipo_activo
				$join_estado_cerrada
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
				GROUP BY tarea.id_orden_trabajo
			) AS fechas ON fechas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
				  id_orden_trabajo, 
				  case when count(id_orden_trabajo) = 1 then nombre_activo else 'VARIOS' end AS nombre_activo,
				  count(id_orden_trabajo) AS nro_activos
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tarea.id_activo,
						CONCAT(TRIM(activo.codigo),' - ',TRIM(activo.placa)) AS nombre_activo
					FROM tarea
					INNER JOIN activo ON activo.id_activo = tarea.id_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, tarea.id_activo
				) AS activos
				GROUP BY 1
			) AS activos ON activos.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo,
					id_clasificacion,
					case when count(id_orden_trabajo) = 1 then tarea else 'VARIOS' end AS tarea,
					count(id_orden_trabajo) AS nro_tareas
				FROM(
					SELECT 
						tarea.id_orden_trabajo,
						tar_teo.id_tarea_teorica,
						tar_teo.id_clasificacion,
						tar_pol.id_tarea_politica,
						CONCAT(TRIM(accion.nombre),' ',CASE WHEN tar_teo.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(comp.nombre) END) AS tarea
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica AS tar_teo ON tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica
					INNER JOIN accion ON accion.id_accion = tar_teo.id_accion
					LEFT JOIN parte ON parte.id_parte = tar_teo.id_parte
					LEFT JOIN complemento AS comp ON comp.id_complemento = tar_teo.id_complemento 
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
				) AS tareas
				GROUP BY 1
			) AS tareas ON tareas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo,
					case when count(id_orden_trabajo) = 1 then politica else 'VARIOS' end AS politica_manto,
					count(id_orden_trabajo) AS nro_politicas
				  FROM(
					SELECT 
						tarea.id_orden_trabajo, 
						politica.nombre as politica 
					FROM tarea
					INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN politica ON politica.id_politica = tar_pol.id_politica
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, politica.nombre
				  ) AS politicas
				  GROUP BY 1
			) AS politicas ON politicas.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then variable_control else 'VARIOS' end AS variable_control,
					count(id_orden_trabajo) AS nro_variable_control
				FROM(
					SELECT 
						tarea.id_orden_trabajo, variable_control.nombre as variable_control 
					FROM tarea 
					INNER JOIN variable_control ON variable_control.id_variable_control = tarea.id_variable_control
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, variable_control.nombre
				) AS var
				GROUP BY 1
			) AS variable_control ON variable_control.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				  SELECT
					id_orden_trabajo, 
					case when count(id_orden_trabajo) = 1 then valor_var_actual else 'VARIOS' end AS valor_variable,
					count(valor_var_actual) AS nro_valor_variable
				  FROM(
					SELECT 
						tarea.id_orden_trabajo, valor_var_actual 
					FROM tarea
					$join_tipo_activo
					$join_estado_cerrada
					WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
					$cond_ot_tarea
					$cond_activo
					$cond_tipo_activo
					$cond_fechas
					GROUP BY tarea.id_orden_trabajo, valor_var_actual
				  ) AS var
				  GROUP BY 1
			) AS valor_variable ON valor_variable.id_orden_trabajo = ots.id_orden_trabajo
			LEFT JOIN (
				SELECT
					tarea.id_orden_trabajo,
					tarea.id_tarea_politica,
					tarea.id_variable_control,
					tarea.valor_var_actual AS valor_variable,
					tarea.id_activo,
					activo.id_tipo_activo,
					tarea.fecha_inicio,
					tarea.fecha_fin,
					tarea.id_prioridad,
					tarea.id_sintoma,
					tarea.id_causa_basica,
					tarea.id_zona_maquina,
					tarea.id_alistamiento,
					tarea.id_responsable
				FROM tarea
				INNER JOIN activo ON activo.id_activo = tarea.id_activo
				INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1
				$join_estado_cerrada
				WHERE tarea.activate = 1 AND tarea.id_orden_trabajo IS NOT NULL
				$cond_ot_tarea
				$cond_activo
				$cond_tipo_activo
				$cond_fechas
			) AS detalle_tarea ON detalle_tarea.id_orden_trabajo = ots.id_orden_trabajo
			WHERE 1=1 $cond
		";
		// echo "<pre>";print_r($sql);die;
		return Yii::$app->db->createCommand($sql)->queryAll();
    }

	public function ComparendosRealizados(){
		$query = (new Query())
	        ->select([
	        	'nro_identificacion' => 'emp.nro_identificacion',
	        	'nombre' => "UPPER(CONCAT(emp.nombre,' ',emp.apellido))",
	        	'descripcion' => 'doc.descripcion',
	        	'nombre_archivo' => 'doc.nombre',
	        	'fecha_reporte_sistema' => 'doc.fecha_creacion',
	        ])
	        ->from('documento AS doc')
	        ->join('INNER JOIN', 'empleado AS emp', 'doc.id_empleado = emp.id_empleado AND emp.activate = 1')
	        ->andFilterWhere(['=', 'doc.tipo', 6])
	        ->andFilterWhere(['=', 'emp.id_empresa', Yii::$app->user->identity->id_empresa])
	        ->andFilterWhere(['=', 'doc.activate', 1]);
	    return $query->all();
	}

    public function causasAccidentes(){
        $query = (new Query())
            ->select([
                'id_opcion' => 'opcion.id_opcion',
                'nombre' => 'opcion.nombre',
            ])
            ->from('campo_opcion')
            ->join('INNER JOIN', 'opcion', 'campo_opcion.id_opcion = opcion.id_opcion AND opcion.activate = 1')
            ->andFilterWhere(['=', 'id_campo', 0])
            ->orderBy('opcion.nombre ASC');
            $array=[];
            foreach ($query->all() as $key => $value) {
            	$array[$value['id_opcion']] = $value['nombre'];
            }
        return $array;
    }

    /*
	* Se calcula incremento estimado diario con base en historico
	* Se recibe el id activo 
	* Se recibe el fuente para data formulario manto externo
	* Se usa solo para administremos 1. Para el 2 se usa CalculoIncrementoEstimadoDiario
    */
    public function calculoIED($id_activo=null, $fuente = null){
        $query0 = (new Query())
            ->select([
                'fecha_reporte' => 'fecha_inicio_operacion',
                'nro_revision' => 'valor_variable_horas',
                'kilometraje' => 'valor_variable_kms',
                'combustible' => 'valor_variable_horas',
            ])
            ->from('activo')
            ->andFilterWhere(['=', 'id_activo', $id_activo]);

        $query1 = (new Query())
            ->select([
                'fecha_reporte' => 'fecha_reporte',
                'nro_revision' => 'MAX(nro_revision)',
                'kilometraje' => 'MAX(kilometraje)',
                'combustible' => 'MAX(combustible)',
            ])
            ->from('alistamiento')
            ->andFilterWhere(['=', 'id_activo', $id_activo])
            ->groupBy('fecha_reporte');

		$query = (new \yii\db\Query())
		    ->from(['total' => $query0->union($query1)])
		    ->orderBy(['fecha_reporte' => SORT_DESC])
			->limit(isset(Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa])?Yii::$app->params['datos_historicos_ied'][Yii::$app->user->identity->id_empresa]:4);
		if($fuente){
			return $query->all();
		}

        $array=[];$fecha_anterior = null;$kms_anterior = null;
		foreach ($query->all() as $key => $value) {
			if(!isset($fecha_anterior)){
				$fecha_anterior = $value['fecha_reporte'];
				$kms_anterior = $value['kilometraje'];
			}
			else{
				$datetime1 = date_create($fecha_anterior);
				$datetime2 = date_create($value['fecha_reporte']);
				$interval = date_diff($datetime2, $datetime1);
				$dif_dias = $interval->format('%R%a');
				$dif_kms = $kms_anterior - $value['kilometraje'];
				// echo $fecha_anterior. ' - '. $value['fecha_reporte'].' = '.$dif_dias.'<br>';
				// echo $kms_anterior.' - '.$value['kilometraje'].' = '.$dif_kms;echo "<br>";
				$array[] = $dif_kms / (($dif_dias > 0)?$dif_dias:1);
				$fecha_anterior = $value['fecha_reporte'];
				$kms_anterior = $value['kilometraje'];
			}
		}
		// Yii::error("$placa -> ied: " . print_r( number_format(array_sum($array) / (count($array)>0?count($array):1), 0), true), "error");
		// return $ied = number_format(array_sum($array) / (count($array)>0?count($array):1), 0);
		return $ied = round(array_sum($array) / (count($array)>0?count($array):1),0);
    }

    public function SistemasMedida($estado = 0){
		$select = "
			SELECT id_grupo, grupo, unidades.id_sistema_medida, upper(nombre) as nombre
			FROM (
			  select grupo.id_sistema_medida AS id_grupo ,CONCAT(upper(sistema_medida.nombre),' - ',UPPER(grupo.nombre)) as grupo 
			  from sistema_medida 
			  inner join sistema_medida AS grupo ON grupo.sistema_medida_padre_id = sistema_medida.id_sistema_medida and grupo.activate = $estado AND grupo.tipo IN ('S','G')
			  where sistema_medida.tipo IN ('S','G') AND sistema_medida.activate = $estado
			  order by sistema_medida.tipo
			) AS grupos
			INNER JOIN sistema_medida AS unidades ON unidades.sistema_medida_padre_id = grupos.id_grupo and unidades.activate = $estado AND unidades.tipo IN ('U')
			ORDER BY grupo, nombre
		";
		$data = [];
		foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
			$data[$value['grupo']][$value['id_sistema_medida']] = ($value['nombre']);
		}
		return $data;
    }

    public function GrupoInventario($estado = 0){
		$select = "
			SELECT 
				grupo.id_grupo_inventario as id_grupo, 
				upper(grupo.nombre) as nombre_grupo, 
				subgrupo.id_grupo_inventario as id_subgrupo, 
				upper(subgrupo.nombre) as nombre_subgrupo
			FROM grupo_inventario as grupo
			INNER JOIN grupo_inventario AS subgrupo ON subgrupo.grupo_inventario_padre_id = grupo.id_grupo_inventario
			AND subgrupo.activate = $estado
			WHERE grupo.grupo_inventario_padre_id IS NULL AND grupo.activate = $estado
			ORDER BY grupo.nombre, subgrupo.nombre
		";
		$data = [];
		foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
			$data[$value['nombre_grupo']][$value['id_subgrupo']] = ($value['nombre_subgrupo']);
		}
		return $data;
    }

    public function ConsultaGeneralPartes($id = null, $array_campos){
    	$cond = '';$cond_atributo = '';$cond_parte_marca_ubicacion='';
    	if($id <> null){
			$cond = 'where parte.id_parte ='.$id;
			$cond_atributo = ' AND parte_parte_atributo.id_parte = '.$id;
			$cond_parte_marca_ubicacion = " where parte_marca_id IN (select id_parte_marca from parte_marca where parte_id IN ($id))";
    	}

		$lista_campos = '';$array_lista_join = [];
		foreach ($array_campos as $key => $value) {
			$lista_campos.=$value['campo'].',';
			if(isset($value['relacion']))
				$array_lista_join[] = trim($value['relacion']);
		}
		$lista_campos = trim($lista_campos, ',');

		if($array_lista_join){
			$array_lista_join = array_values(array_unique($array_lista_join));
			$lista_join = implode(' ', $array_lista_join);			
		}

		$temp = "
			DROP TEMPORARY TABLE IF EXISTS loc_fabricacion;
			CREATE TEMPORARY TABLE IF NOT EXISTS `loc_fabricacion` (
			  `id_localidad` integer(11) NULL,
			  `loc_fabricacion` varchar(500) NULL,
			  INDEX `indice_loc_fabricacion`(`id_localidad`)
			);

			INSERT INTO loc_fabricacion (id_localidad, loc_fabricacion)
			SELECT
				id_localidad, 
				CONCAT(UPPER(continente.nombre),'-',UPPER(pais.nombre),'-',UPPER(departamento.nombre),'-',UPPER(ciudad.nombre),'-',UPPER(localidad.nombre)) AS loc_fabricacion
			FROM ciudad
			INNER JOIN departamento ON departamento.id_departamento = ciudad.id_departamento
			INNER JOIN localidad ON localidad.id_ciudad = ciudad.id_ciudad
			INNER JOIN pais ON pais.id_pais = departamento.id_pais
			INNER JOIN continente ON continente.id_continente = pais.id_continente;

			DROP TEMPORARY TABLE IF EXISTS unidad_medida_compra;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_compra` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_compra`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_compra (unidad_medida, id_sistema_medida)
			SELECT 
				CONCAT(grupo,' - ',upper(nombre)) as unidad_medida, unidades.id_sistema_medida
			FROM (
			  select grupo.id_sistema_medida AS id_grupo ,CONCAT(upper(sistema_medida.nombre),' - ',UPPER(grupo.nombre)) as grupo 
			  from sistema_medida 
			  inner join sistema_medida AS grupo ON grupo.sistema_medida_padre_id = sistema_medida.id_sistema_medida AND grupo.tipo IN ('S','G')
			  where sistema_medida.tipo IN ('S','G')
			  order by sistema_medida.tipo
			) AS grupos
			INNER JOIN sistema_medida AS unidades ON unidades.sistema_medida_padre_id = grupos.id_grupo AND unidades.tipo IN ('U')
			ORDER BY grupo, nombre;

			DROP TEMPORARY TABLE IF EXISTS unidad_medida_adicional_compra;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_adicional_compra` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_adicional_compra`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_adicional_compra (unidad_medida, id_sistema_medida)
			SELECT 
				unidad_medida, id_sistema_medida
			FROM unidad_medida_compra;

			DROP TEMPORARY TABLE IF EXISTS unidad_medida_fabricante;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_fabricante` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_fabricante`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_fabricante (unidad_medida, id_sistema_medida)
			SELECT 
				unidad_medida, id_sistema_medida
			FROM unidad_medida_compra;

			DROP TEMPORARY TABLE IF EXISTS unidad_medida_garantia;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_garantia` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_garantia`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_garantia (unidad_medida, id_sistema_medida)
			SELECT 
				unidad_medida, id_sistema_medida
			FROM unidad_medida_compra;

			DROP TEMPORARY TABLE IF EXISTS loc_proveedor;
			CREATE TEMPORARY TABLE IF NOT EXISTS `loc_proveedor` (
				`id_localidad` integer(11) NULL,
				`loc_proveedor` varchar(500) NULL,
				INDEX `indice_loc_proveedor`(`id_localidad`)
			);

			INSERT INTO loc_proveedor (id_localidad, loc_proveedor)
			SELECT
				id_localidad, 
				CONCAT(UPPER(continente.nombre),'-',UPPER(pais.nombre),'-',UPPER(departamento.nombre),'-',UPPER(ciudad.nombre),'-',UPPER(localidad.nombre)) AS loc_proveedor
			FROM ciudad
			INNER JOIN departamento ON departamento.id_departamento = ciudad.id_departamento
			INNER JOIN localidad ON localidad.id_ciudad = ciudad.id_ciudad
			INNER JOIN pais ON pais.id_pais = departamento.id_pais
			INNER JOIN continente ON continente.id_continente = pais.id_continente;

			DROP TEMPORARY TABLE IF EXISTS atributos;
			CREATE TEMPORARY TABLE IF NOT EXISTS `atributos` (
				`id_parte` integer(11) NULL,
				`id_parte_marca` integer(11) NULL,
				`nombre` varchar(500) NULL,
				`valor` varchar(500) NULL,
				`etapa` varchar(500) NULL,
				INDEX `indice_atributos`(`id_parte`)
			);

			INSERT INTO atributos (id_parte, id_parte_marca, nombre, valor, etapa)
			SELECT parte_parte_atributo.id_parte, parte_parte_atributo.id_parte_marca,
				parte_atributo.nombre,
				CASE WHEN opciones_parte_atributo.nombre IS NULL THEN parte_parte_atributo.valor ELSE opciones_parte_atributo.nombre END AS valor,
				CASE WHEN proceso = 1 THEN 'Creación' WHEN proceso = 2 THEN 'Caracterización' WHEN proceso=3 THEN 'Atributos' END as etapa 
			FROM parte_parte_atributo
			INNER JOIN parte_atributo ON parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo
			LEFT JOIN opciones_parte_atributo ON CASE WHEN parte_atributo.tipo = 'select' THEN parte_parte_atributo.valor = opciones_parte_atributo.id_opciones_atributo_parte ELSE 1=2 END
			WHERE parte_parte_atributo.activate = 1 
			$cond_atributo;

			DROP TEMPORARY TABLE IF EXISTS temp_parte_marca_ubicacion;
			CREATE TEMPORARY TABLE IF NOT EXISTS `temp_parte_marca_ubicacion` (
				`parte_marca_id` integer(11) NULL,
				`id_proveedor` integer(11) NULL,
				`descripcion` varchar(500) NULL,
				`localidad_id` integer(11) NULL,
				`lugar_consecucion` varchar(500) NULL,
				`tiempo_respuesta` varchar(500) NULL,
				`tipo` varchar(500) NULL,
				`loc_proveedor` varchar(500) NULL,
				INDEX `indice_temp_parte_marca_ubicacion`(`parte_marca_id`)
			);

			INSERT INTO temp_parte_marca_ubicacion (parte_marca_id, id_proveedor, descripcion, localidad_id, lugar_consecucion, tiempo_respuesta, tipo, loc_proveedor)
			select 
			  parte_marca_ubicacion.parte_marca_id,
			  parte_marca_ubicacion.id_proveedor,
			  proveedor.descripcion,
			  parte_marca_ubicacion.localidad_id,
			  parte_marca_ubicacion.lugar_consecucion,
			  parte_marca_ubicacion.tiempo_respuesta,
			  parte_marca_ubicacion.tipo,
			  loc_proveedor.loc_proveedor
			from parte_marca_ubicacion
			left join localidad ON localidad.id_localidad = parte_marca_ubicacion.localidad_id
			left join loc_proveedor ON loc_proveedor.id_localidad = localidad.id_localidad
			inner join proveedor ON proveedor.id_proveedor = parte_marca_ubicacion.id_proveedor
			$cond_parte_marca_ubicacion;
		";
		Yii::$app->db->createCommand($temp)->execute();

		$select = "
		    SELECT DISTINCT
		    	$lista_campos
		    FROM parte
		    INNER JOIN grupo_inventario ON grupo_inventario.id_grupo_inventario = parte.grupo_inventario_id
		    INNER JOIN parte_marca ON parte.id_parte = parte_marca.parte_id
		    INNER JOIN marca ON marca.id_marca = parte_marca.marca_id
		    LEFT JOIN tipo_embalaje ON tipo_embalaje.id_tipo_embalaje = parte_marca.id_tipo_embalaje
		    LEFT JOIN disposicion_final ON disposicion_final.id_disposicion_final = parte_marca.id_disposicion_final
		    LEFT JOIN parte_marca_relacion_tmaestra ON parte_marca_relacion_tmaestra.id_parte_marca = parte_marca.id_parte_marca
		    LEFT JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = parte_marca_relacion_tmaestra.id_calidad_repuesto
		    LEFT JOIN tipo_fabricacion ON tipo_fabricacion.id_tipo_fabricacion = parte_marca_relacion_tmaestra.id_tipo_fabricacion
		    LEFT JOIN intervalo_peso ON intervalo_peso.id_intervalo_peso = parte_marca_relacion_tmaestra.id_intervalo_peso
		    LEFT JOIN intervalo_volumen ON intervalo_volumen.id_intervalo_volumen = parte_marca_relacion_tmaestra.id_intervalo_volumen
			$lista_join
		    $cond
		";
		// echo "<pre>".$temp."<br>".$select;die;

		$drop_temp = "
			DROP TEMPORARY TABLE IF EXISTS loc_fabricacion;
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_compra;
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_adicional_compra;
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_fabricante;
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_garantia;
			DROP TEMPORARY TABLE IF EXISTS loc_proveedor;
			DROP TEMPORARY TABLE IF EXISTS atributos;
			DROP TEMPORARY TABLE IF EXISTS temp_parte_marca_ubicacion;
		";
		Yii::$app->db->createCommand($drop_temp)->execute();

		return Yii::$app->db->createCommand($select)->queryAll();
    }

    public function MarcaPartes($id, $estado = 0){
		// if($estado == 1){
		// 	$estado = null;
		// }

		$array_data = [];
        $query = (new Query())
            ->select([
                'id_parte_marca' => 'part_marc.id_parte_marca',
                'codigo_barra_id' => 'part_marc.codigo_barra_id',
                'id_marca' => 'marc.id_marca',
                'marca' => 'marc.nombre',
                'referencia_alterna' => 'part_marc.referencia_alterna',
                'descripcion_extension' => 'part_marc.descripcion_extension',
                'id_tipo_embalaje' => 'tip_emb.id_tipo_embalaje',
                'id_disposicion_final' => 'dis_fin.id_disposicion_final',
				'contaminante' => 'part_marc.contaminante_id',
				'id_requisito_almacenamiento' => 'pm_ra.id_requisito_almacenamiento',
				'id_material_fabricacion' => 'pa_mf.id_material_fabricacion',
				'valor_porcentaje' => 'pa_mf.valor_porcentaje',
				'lugar_fabricacion' => 'lug_fab.id_localidad',
				'unidad_medida_fabr' => 'part_marc.unidad_medida_id',
				'valor_nuevo' => 'part_marc.valor_nuevo',
				'valor_limite' => 'part_marc.valor_limite',
				'unidad_medida_garantia' => 'part_marc.unidad_medida_garantia',
				'valor_garantia' => 'part_marc.valor_garantia',
				'id_calidad_repuesto' => 'pm_rt.id_calidad_repuesto',       
                'id_tipo_fabricacion' => 'pm_rt.id_tipo_fabricacion',
                'id_intervalo_volumen' => 'pm_rt.id_intervalo_volumen',
                'id_intervalo_peso' => 'pm_rt.id_intervalo_peso',                
                'caducidad' => 'pm_rt.caducidad',
                'id_clase_activo' => 'cla_act.id_clase_activo',
                'clase_activo' => 'cla_act.nombre',
                'id_modelo' => 'mod.id_modelo',
                'modelo' => 'mod.nombre',
                'original' => 'part_marc.original',
                'id_tipo_eje' => 'pm_tp.id_tipo_eje',
                'id_sistema_medida' => 'pm_tp.id_sistema_medida',
                'valor' => 'pm_tp.valor',
            ])
            ->from('parte_marca AS part_marc')
            ->join('INNER JOIN', 'marca AS marc', 'marc.id_marca = part_marc.marca_id AND marc.activate = 1 AND marc.id_empresa = '.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'parte_marca_relacion_tmaestra AS pm_rt', 'part_marc.id_parte_marca = pm_rt.id_parte_marca AND pm_rt.activate = 1')
			->join('LEFT JOIN', 'parte_marca_tipo_eje AS pm_tp', 'part_marc.id_parte_marca = pm_tp.id_parte_marca AND pm_tp.activate = 1')
			->join('LEFT JOIN', 'tipo_embalaje AS tip_emb', 'tip_emb.id_tipo_embalaje = part_marc.id_tipo_embalaje AND tip_emb.activate = 1 AND tip_emb.id_empresa = '.Yii::$app->user->identity->id_empresa)
            ->join('LEFT JOIN', 'disposicion_final AS dis_fin', 'dis_fin.id_disposicion_final = part_marc.id_disposicion_final AND dis_fin.activate = 1 AND dis_fin.id_empresa = '.Yii::$app->user->identity->id_empresa)
            ->join('LEFT JOIN', 'parte_marca_requisito_almacenamiento AS pm_ra', 'part_marc.id_parte_marca = pm_ra.id_parte_marca AND pm_ra.activate = 1')
            ->join('LEFT JOIN', 'parte_marca_material_fabricacion AS pa_mf', 'part_marc.id_parte_marca = pa_mf.id_parte_marca AND pa_mf.activate = 1')
            ->join('LEFT JOIN', 'lugar_fabricacion_parte AS lug_fab', 'part_marc.id_parte_marca = lug_fab.id_parte_marca AND lug_fab.activate = 1')
            ->join('LEFT JOIN', 'clase_activo AS cla_act', 'part_marc.id_clase_activo = cla_act.id_clase_activo AND cla_act.activate = 1')
            ->join('LEFT JOIN', 'modelo AS mod', 'part_marc.id_modelo = mod.id_modelo AND mod.activate = 1')
            ->andFilterWhere(['=', 'parte_id', $id])
            // ->andFilterWhere(['<>', 'part_marc.activate', $estado])
            ->andFilterWhere(['=', 'part_marc.activate', $estado])
            ->orderBy('part_marc.id_parte_marca');
        $i=0;
        foreach ($query->all() as $key => $value) {
			$inventario = Inventario::find()
				->andFilterWhere(['=', 'id_parte_marca', $value['id_parte_marca']])
				->andFilterWhere(['=', 'activate', 1])
				->orderBy('id_inventario DESC')
				->Limit(1)
			->One();
			// echo "<pre>";print_r($inventario->attributes['cantidad_inventario']);die;
			
        	$array_data[$value['id_marca']][$value['id_parte_marca']]['parte_marca']  = [
                'id_parte_marca' => $value['id_parte_marca'],
                'id_marca' => $value['id_marca'],
                'marca' => $value['marca'],
                'referencia_alterna' => $value['referencia_alterna'],
                'descripcion_extension' => $value['descripcion_extension'],
       			'id_tipo_embalaje' => $value['id_tipo_embalaje'],
                'id_disposicion_final' => $value['id_disposicion_final'],
				'contaminante' => $value['contaminante'],
				'unidad_medida_fabr' => $value['unidad_medida_fabr'],
				'valor_nuevo' => $value['valor_nuevo'],
				'valor_limite' => $value['valor_limite'],
				'unidad_medida_garantia' => $value['unidad_medida_garantia'],
				'valor_garantia' => $value['valor_garantia'],
				'id_calidad_repuesto' => $value['id_calidad_repuesto'],
				'id_tipo_fabricacion' => $value['id_tipo_fabricacion'],
				'id_intervalo_volumen' => $value['id_intervalo_volumen'],
				'id_intervalo_peso' => $value['id_intervalo_peso'],
				'id_clase_activo' => $value['id_clase_activo'],
				'clase_activo' => $value['clase_activo'],
				'id_modelo' => $value['id_modelo'],
				'modelo' => $value['modelo'],
				'codigo_barra_id' => $value['codigo_barra_id'],
				'caducidad' => $value['caducidad'],
				'original' => $value['original'],
				'inventario' => $inventario->attributes['cantidad_inventario'],
        	];

        	$array_data_requ[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['id_requisito_almacenamiento'][$value['id_requisito_almacenamiento']]= $value['id_requisito_almacenamiento'];

        	$array_data_mat[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['id_material_fabricacion'][$value['id_material_fabricacion']]= $value['id_material_fabricacion'];

        	$array_data_lug[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['lugar_fabricacion'][$value['lugar_fabricacion']]= $value['lugar_fabricacion'];

			$array_data_medidasrecomendadas[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['medidas_recomendadas'][$value['id_tipo_eje']] = [
				'id_sistema_medida' => $value['id_sistema_medida'],
				'valor' => $value['valor']
			];
        }

        $query = (new Query())
            ->select([
            	'id_marca' => 'marc.id_marca',
                'id_parte_marca' => 'part_marc.id_parte_marca',
                'localidad_id' => 'pm_ub.localidad_id',
                'id_proveedor' => 'pm_ub.id_proveedor',
                'lugar_consecucion' => 'pm_ub.lugar_consecucion',
                'tiempo_respuesta' => 'pm_ub.tiempo_respuesta',
            ])
            ->from('parte_marca AS part_marc')
            ->join('INNER JOIN', 'marca AS marc', 'marc.id_marca = part_marc.marca_id AND marc.activate = 1 AND marc.id_empresa = '.Yii::$app->user->identity->id_empresa)
            ->join('LEFT JOIN', 'parte_marca_ubicacion AS pm_ub', 'pm_ub.parte_marca_id = part_marc.id_parte_marca AND pm_ub.activate = 1')
            ->andFilterWhere(['=', 'parte_id', $id])
            // ->andFilterWhere(['<>', 'part_marc.activate', $estado]);
            ->andFilterWhere(['=', 'part_marc.activate', $estado]);
        foreach ($query->all() as $key => $value) {
        	$array_data[$value['id_marca']][$value['id_parte_marca']]['consecucion']  = [
                'id_parte_marca' => $value['id_parte_marca'],
       			'localidad_id' => $value['localidad_id'],
                'id_proveedor' => $value['id_proveedor'],
				'lugar_consecucion' => $value['lugar_consecucion'],
				'tiempo_respuesta' => $value['tiempo_respuesta'],
        	];

			$array_data[$value['id_marca']][$value['id_parte_marca']]['id_requisito_almacenamiento'] = $array_data_requ[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['id_requisito_almacenamiento'];
			$array_data[$value['id_marca']][$value['id_parte_marca']]['id_material_fabricacion'] = $array_data_mat[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['id_material_fabricacion'];

			$array_data[$value['id_marca']][$value['id_parte_marca']]['valor_porcentaje'] = $array_data_mat_valor[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['valor_porcentaje'];

			$array_data[$value['id_marca']][$value['id_parte_marca']]['lugar_fabricacion'] = $array_data_lug[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['lugar_fabricacion'];

			$array_data[$value['id_marca']][$value['id_parte_marca']]['medidas_recomendadas'] = $array_data_medidasrecomendadas[$value['id_marca']][$value['id_parte_marca']]['parte_marca']['medidas_recomendadas'];
        }

        return $array_data;
    }

    public function DocumentoExternoParte($id){
		$select = "
			SELECT 
			  documento_externo.id_documento_externo, documento_externo.nombre,
			  documento_externo_parte.id_documento_externo AS id_asignado
			FROM documento_externo 
			LEFT JOIN documento_externo_parte ON documento_externo_parte.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_parte.id_parte = ".$id."
			WHERE documento_externo.activate = 1
		";
		$data = [];
		foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
			$data[$value['id_documento_externo']] = [
				'nombre' => $value['nombre'],
				'asignado' => $value['id_asignado'],
			];
		}
		return $data;
    }

    public function AtributosEmpleado($id_empleado = null, $proceso = null){
		$innerjoin = "left join empleado_empleado_atributo on empleado_atributo.id_empleado_atributo = empleado_empleado_atributo.id_empleado_atributo 
			  and empleado_empleado_atributo.id_empleado = $id_empleado and empleado_empleado_atributo.activate = 1";
		$campo = 'empleado_empleado_atributo.valor,  ';
    	if(!isset($id_empleado) && empty($id_empleado)){
    		$innerjoin = '';
    		$campo = '';
    	}

    	$cond_proceso = " AND proceso = $proceso";
    	if(!isset($proceso) && empty($proceso))
    		$cond_proceso = '';

        $select = "
			select 
			empleado_atributo.id_empleado_atributo,
			empleado_atributo.nombre,
			empleado_atributo.orden,
			empleado_atributo.tipo,
			empleado_atributo.texto_ayuda,
			$campo
			opciones_empleado_atributo.id_opciones_atributo_empleado as id_opcion,
			opciones_empleado_atributo.nombre as nombre_opcion
			from empleado_atributo
			left join opciones_empleado_atributo on empleado_atributo.id_empleado_atributo =  opciones_empleado_atributo.id_empleado_atributo
			  and opciones_empleado_atributo.activate = 1
			$innerjoin
			where empleado_atributo.activate = 1 $cond_proceso
			order by orden
        ";   // exit("<pre>".$select);

        $array = [];$array_opciones = [];
        foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
        	if($value['id_opcion']){
	        	$array_opciones[$value['id_empleado_atributo']][]= [
	        		'id_opcion' => $value['id_opcion'],
	        		'nombre_opcion' => $value['nombre_opcion'],
	        	];        		
        	}


            $array[$value['id_empleado_atributo']] = [
                'nombre' => $value['nombre'],
                'tipo' => $value['tipo'],
                'texto_ayuda' => $value['texto_ayuda'],
                'valor' => isset($value['valor'])?$value['valor']:'',
            ];
        }

        foreach ($array as $key => $value) {
        	if(isset($array_opciones[$key])){
				$array[$key]['opciones'] = $array_opciones[$key];
        	}
        }

        return $array;
	}

	// Consultar los valores de los atributos que pertecen a la parte
	public function AtributosParte($id_parte = null, $proceso = null){
		$innerjoin = "left join parte_parte_atributo on parte_atributo.id_parte_atributo = parte_parte_atributo.id_parte_atributo 
			  and parte_parte_atributo.id_parte = $id_parte and parte_parte_atributo.activate = 1";
		$campo = 'parte_parte_atributo.valor, parte_parte_atributo.id_parte_marca, ';
    	if(!isset($id_parte) && empty($id_parte)){
    		$innerjoin = '';
    		$campo = '';
    	}

    	$cond_proceso = " AND proceso = $proceso";
    	if(!isset($proceso) && empty($proceso))
    		$cond_proceso = '';

        $select = "
			select 
			parte_atributo.id_parte_atributo,
			parte_atributo.nombre,
			parte_atributo.orden,
			parte_atributo.tipo,
			parte_atributo.texto_ayuda,
			$campo
			opciones_parte_atributo.id_opciones_atributo_parte as id_opcion,
			opciones_parte_atributo.nombre as nombre_opcion
			from parte_atributo
			left join opciones_parte_atributo on parte_atributo.id_parte_atributo =  opciones_parte_atributo.id_parte_atributo
			  and opciones_parte_atributo.activate = 1
			$innerjoin
			where parte_atributo.activate = 1 $cond_proceso
			order by orden
        ";    
		// if($proceso == 2){ exit("<pre>".$select);echo "<pre>".$select;}
        $array = [];$array_opciones = [];
        foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
        	if($value['id_opcion']){
	        	$array_opciones[$value['id_parte_atributo']][$value['id_opcion']]= [
	        		'id_opcion' => $value['id_opcion'],
	        		'nombre_opcion' => $value['nombre_opcion'],
	        	];        		
        	}

        	// Condicional porque los atributos de la caracterizacion x marca
			if($proceso == 2){

				if(!isset($value['id_parte_marca']))$value['id_parte_marca'] = 'id_parte_marca';

	            $array[$value['id_parte_marca']][$value['id_parte_atributo']] = [
	                'nombre' => $value['nombre'],
	                'tipo' => $value['tipo'],
	                'texto_ayuda' => $value['texto_ayuda'],
	                'valor' => isset($value['valor'])?$value['valor']:'',
	                'id_parte_marca' => isset($value['id_parte_marca'])?$value['id_parte_marca']:'',
	            ];
			}else{
	            $array[$value['id_parte_atributo']] = [
	                'nombre' => $value['nombre'],
	                'tipo' => $value['tipo'],
	                'texto_ayuda' => $value['texto_ayuda'],
	                'valor' => isset($value['valor'])?$value['valor']:'',
	                // 'id_parte_marca' => isset($value['id_parte_marca'])?$value['id_parte_marca']:'',
	            ];
			}
        }

/*
if($proceso == 2){
echo "<pre>";	
print_r($array_opciones);
print_r($array);
}
		
		
		$aux = $array;
		if($proceso == 2){
				
						   
				  
   
	
	
				  
					  
			foreach ($array as $key => $value) {
				foreach ($value as $key1 => $value1) {
					if(isset($array_opciones[$key1])){
						$array[$key][$key1]['opciones'] = $array_opciones[$key1];
		
	   
					}
				}
			}
		}else{
			foreach ($array as $key => $value) {
				if(isset($array_opciones[$key])){
					$array[$key]['opciones'] = $array_opciones[$key];
	   
	  
				}
			}
		}
	
	



if($proceso == 2){
echo "<pre>=================================================11111";
print_r($array);
}		
*/	

        foreach ($array as $key => $value) {
        	if(isset($array_opciones[$key])){
				$array[$key]['opciones'] = $array_opciones[$key];
        	}
        }

        return $array;
	}

	// Consultar los valores de los atributos que pertecen al activo
	public function AtributosActivo($id_activo = null, $proceso = null){
		$innerjoin = "left join activo_activo_atributo on activo_atributo.id_activo_atributo = activo_activo_atributo.id_activo_atributo 
			  and activo_activo_atributo.id_activo = $id_activo and activo_activo_atributo.activate = 1";
		$campo = 'activo_activo_atributo.valor,  ';
    	if(!isset($id_activo) && empty($id_activo)){
    		$innerjoin = '';
    		$campo = '';
    	}

    	$cond_proceso = " AND proceso = $proceso";
    	if(!isset($proceso) && empty($proceso))
    		$cond_proceso = '';

        $select = "
			select 
			activo_atributo.id_activo_atributo,
			activo_atributo.nombre,
			activo_atributo.orden,
			activo_atributo.tipo,
			activo_atributo.texto_ayuda,
			$campo
			opciones_activo_atributo.id_opciones_atributo_parte as id_opcion,
			opciones_activo_atributo.nombre as nombre_opcion
			from activo_atributo
			left join opciones_activo_atributo on activo_atributo.id_activo_atributo =  opciones_activo_atributo.id_activo_atributo
			  and opciones_activo_atributo.activate = 1
			$innerjoin
			where activo_atributo.activate = 1 $cond_proceso
			order by orden
        ";   // exit("<pre>".$select);

        $array = [];$array_opciones = [];
        foreach (Yii::$app->db->createCommand($select)->queryAll() as $key => $value) {
        	if($value['id_opcion']){
	        	$array_opciones[$value['id_activo_atributo']][]= [
	        		'id_opcion' => $value['id_opcion'],
	        		'nombre_opcion' => $value['nombre_opcion'],
	        	];        		
        	}


            $array[$value['id_activo_atributo']] = [
                'nombre' => $value['nombre'],
                'tipo' => $value['tipo'],
                'texto_ayuda' => $value['texto_ayuda'],
                'valor' => isset($value['valor'])?$value['valor']:'',
            ];
        }

        foreach ($array as $key => $value) {
        	if(isset($array_opciones[$key])){
				$array[$key]['opciones'] = $array_opciones[$key];
        	}
        }

        return $array;
	}

    public function ConsultaGeneralActivos($id = null, $array_campos){
    	$cond = 'WHERE activo.id_tipo_activo > 0';$cond_atributo = '';
    	if($id <> null){
			$cond.= ' AND activo.id_activo = '.$id;
			$cond_atributo = ' AND activo_activo_atributo.id_activo = '.$id;
    	}

		// echo "<pre>";print_r($array_campos); die;
		$lista_campos = '';$lista_join = [];
		foreach ($array_campos as $key => $value) {
			$lista_campos.=$value['campo'].',';
			if(isset($value['relacion'])){
				// echo "<pre><br/>".trim($value['relacion']);
				// $lista_join[] = trim($value['relacion']);

				$relacion = preg_replace('/\s+/', ' ', trim($value['relacion'])); // quita saltos de línea y múltiples espacios
				$join = preg_split('/(?=(LEFT\s+JOIN))/i', $relacion, -1, PREG_SPLIT_NO_EMPTY);	// crear array con sentencias join
				$join = array_map('trim', $join);	// quita espacios en blanco
					$lista_join = array_unique(array_merge($join, $lista_join));
			}
		}
		$lista_campos = trim($lista_campos, ',');
		$lista_join = implode(' ', $lista_join);
		// echo "<pre>->";print_r($lista_join);die;

		$temp = "
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_medida;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_medida` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_medida`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_medida (unidad_medida, id_sistema_medida)
			SELECT 
				CONCAT(grupo,' - ',upper(nombre)) as unidad_medida, unidades.id_sistema_medida
			FROM (
			  select grupo.id_sistema_medida AS id_grupo ,CONCAT(upper(sistema_medida.nombre),' - ',UPPER(grupo.nombre)) as grupo 
			  from sistema_medida 
			  inner join sistema_medida AS grupo ON grupo.sistema_medida_padre_id = sistema_medida.id_sistema_medida AND grupo.tipo IN ('S','G')
			  where sistema_medida.tipo IN ('S','G')
			  order by sistema_medida.tipo
			) AS grupos
			INNER JOIN sistema_medida AS unidades ON unidades.sistema_medida_padre_id = grupos.id_grupo AND unidades.tipo IN ('U')
			ORDER BY grupo, nombre;
 
			DROP TEMPORARY TABLE IF EXISTS unidad_medida_peso;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_peso` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_peso`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_peso (unidad_medida, id_sistema_medida)
			SELECT 
				unidad_medida, id_sistema_medida
			FROM unidad_medida_medida;

			DROP TEMPORARY TABLE IF EXISTS unidad_medida_capacidad;
			CREATE TEMPORARY TABLE IF NOT EXISTS `unidad_medida_capacidad` (
			  `id_sistema_medida` integer(11) NULL,
			  `unidad_medida` varchar(500) NULL,
			  INDEX `indice_unidad_medida_capacidad`(`id_sistema_medida`)
			);

			INSERT INTO unidad_medida_capacidad (unidad_medida, id_sistema_medida)
			SELECT 
				unidad_medida, id_sistema_medida
			FROM unidad_medida_medida;

			DROP TEMPORARY TABLE IF EXISTS atributos;
			CREATE TEMPORARY TABLE IF NOT EXISTS `atributos` (
				`id_activo` integer(11) NULL,
				`nombre` varchar(500) NULL,
				`valor` varchar(500) NULL,
				`etapa` varchar(500) NULL,
				INDEX `indice_atributos`(`id_activo`)
			);

			INSERT INTO atributos (id_activo, nombre, valor, etapa)
			SELECT
				activo_activo_atributo.id_activo, activo_atributo.nombre,
				CASE WHEN opciones_activo_atributo.nombre IS NULL THEN activo_activo_atributo.valor ELSE opciones_activo_atributo.nombre END AS valor,
				CASE WHEN proceso = 1 THEN 'Creación' WHEN proceso = 2 THEN 'Caracterización' WHEN proceso=3 THEN 'Atributos' END as etapa 
			FROM activo_activo_atributo
			INNER JOIN activo_atributo ON activo_atributo.id_activo_atributo = activo_activo_atributo.id_activo_atributo
			LEFT JOIN opciones_activo_atributo ON CASE WHEN activo_atributo.tipo = 'select' THEN activo_activo_atributo.valor = opciones_activo_atributo.id_opciones_atributo_parte ELSE 1 = 2 END
			WHERE activo_activo_atributo.activate = 1 
			$cond_atributo;
		";
		Yii::$app->db->createCommand($temp)->execute();

		$select = "
			SELECT DISTINCT
				$lista_campos
			FROM activo
			-- LEFT JOIN activo_activo_atributo ON activo.id_activo = activo_activo_atributo.id_activo
			-- LEFT JOIN activo_atributo ON activo_atributo.id_activo_atributo = activo_activo_atributo.id_activo_atributo
			$lista_join
			$cond
		";
		// echo "<pre>$temp<br>".$select;die;
		return Yii::$app->db->createCommand($select)->queryAll();
    }

    public function clonacionActivo($id_activo = null, $codigo, $nombre, $id_calidad_repuesto){
        try{
        	$nombre = strtoupper($nombre);
        	$transaction = Yii::$app->db->beginTransaction();
	    	if($id_activo == null){
				return -1;
	    	}

			$insert_nodo = "
				INSERT INTO estructura_arbol(
				  codigo
				  ,nombre
				  ,orden
				  ,orden_activo
				  ,icono
				  ,estructura_arbol_padre_id
				  ,id_estructura_activo
				  ,clase_original_id
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				  ,id_arbol
				  ,id_estructura_arbol_clon
				)
				-- NODO BODEGA EN ARBOL ACTIVOS
				SELECT 
					codigo, 
					CASE WHEN '$nombre' = '' THEN nombre ELSE '$nombre' END AS nombre, 
					(SELECT count(id_estructura_arbol)+1 from estructura_arbol) AS orden, 
					(SELECT count(id_estructura_arbol)+1 from estructura_arbol) AS orden_activo, 
					icono, 
					(SELECT id_estructura_arbol FROM estructura_arbol WHERE estructura_arbol_padre_id = 0 AND id_arbol = 2),
					(SELECT id_estructura_arbol FROM estructura_arbol WHERE estructura_arbol_padre_id = 0 AND id_estructura_activo = 0 AND id_arbol = 1),
					clase_original_id, 
					".Yii::$app->user->id." AS usuario_id, 
					now() AS fecha_creacion, 
					activate, 
					id_arbol, 
					id_estructura_arbol_clon 
				FROM estructura_arbol
				WHERE id_estructura_arbol IN (SELECT id_estructura_arbol from activo WHERE id_activo = $id_activo) AND id_arbol = 1
			";
			Yii::$app->db->createCommand($insert_nodo)->execute();

			// $select = "SELECT MAX(id_estructura_arbol) FROM estructura_arbol WHERE id_arbol = 2 AND usuario_id = ".Yii::$app->user->id;
			// echo "<pre>";print_r(Yii::$app->db->createCommand($select)->queryAll());

			$temporary = "
				CREATE TEMPORARY TABLE IF NOT EXISTS estructura_arbol_bodega-- ENGINE=MEMORY 
				AS (
					SELECT
						(SELECT max(id_estructura_arbol) FROM estructura_arbol WHERE usuario_id = ".Yii::$app->user->id." AND id_arbol = 1) AS id_estructura_arbol_activo
						, 
						(SELECT max(id_estructura_arbol) FROM estructura_arbol WHERE usuario_id = ".Yii::$app->user->id." AND id_arbol = 2) AS id_estructura_arbol_bodega
				);
			";
			Yii::$app->db->createCommand($temporary)->execute();

			$select_temporary = "
				SELECT * FROM estructura_arbol_bodega
			";

			$id_estructura_arbol_activo = Yii::$app->db->createCommand($select_temporary)->queryAll()[0]['id_estructura_arbol_activo'];
			$id_estructura_arbol_bodega = Yii::$app->db->createCommand($select_temporary)->queryAll()[0]['id_estructura_arbol_bodega'];

			$update_estructura = "
				-- SE ACTUALIZA ARBOL DE ACTIVOS
				UPDATE estructura_arbol SET 
				  clase_original_id = $id_estructura_arbol_activo
				WHERE id_estructura_arbol = $id_estructura_arbol_activo;
			";
			Yii::$app->db->createCommand($update_estructura)->execute();

	    	$insert_activo = "
				INSERT INTO activo (
				  codigo
				  ,codigo_alterno
				  ,nombre
				  ,Serie_VIN
				  ,marca
				  ,valor_variable_horas
				  ,valor_variable_kms
				  ,fecha_inicio_operacion
				  ,potencia
				  ,unidad_medida_capacidad_id
				  ,valor_capacidad
				  ,color
				  ,cilindrada
				  ,identificacion_propietario
				  ,nombre_propietario
				  ,identificacion_empresa_afilliacion
				  ,nombre_empresa_afilliacion
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				  ,id_criticidad
				  ,id_tipo_servicio
				  ,id_version_pesv
				  ,id_prioridad
				  ,id_tipo_activo
				  ,linea1
				  ,linea2
				  ,linea3
				  ,fronteras
				  ,interfaces
				  ,rotacion
				  ,id_empleado
				  ,ied_variable_horas
				  ,ied_variable_kms
				  ,id_parte
				  ,activo_padre_id
				  ,codigo_padre_id
				  ,id_ubicacion
				  ,id_modelo
				  ,id_modo_operacional
				  ,unidad_medida_medida_id
				  ,alto
				  ,ancho
				  ,largo
				  ,unidad_medida_peso_id
				  ,valor_peso
				  ,numero_orden_compra
				  ,fecha_solicitud
				  ,fecha_llegada
				  ,valor_compra
				  ,fecha_desincorporacion
				  ,id_motivo_desincorporacion
				  ,responsable_desincorporacion
				  ,manera_desincorporacion
				  ,fecha_valor_actual
				  ,valor_actual
				  ,valor_vida_util
				  ,tiene_valor_financiero
				  ,plaqueta_identificacion
				  ,id_estructura_arbol
				  ,id_parte_marca
				  ,id_calidad_repuesto
				)
				SELECT '$codigo' AS codigo, codigo_alterno, CASE WHEN '$nombre' = '' THEN nombre ELSE '$nombre' END AS nombre, Serie_VIN, marca, valor_variable_horas, valor_variable_kms, fecha_inicio_operacion, potencia, unidad_medida_capacidad_id, valor_capacidad, color, cilindrada, identificacion_propietario, nombre_propietario, identificacion_empresa_afilliacion, nombre_empresa_afilliacion, ".Yii::$app->user->id." AS usuario_id, now() AS fecha_creacion, activate, id_criticidad, id_tipo_servicio, id_version_pesv, id_prioridad, id_tipo_activo, linea1, linea2, linea3, fronteras, interfaces, rotacion, id_empleado, ied_variable_horas, ied_variable_kms, id_parte, activo_padre_id, codigo_padre_id, id_ubicacion, id_modelo, id_modo_operacional, unidad_medida_medida_id, alto, ancho, largo, unidad_medida_peso_id, valor_peso, numero_orden_compra, fecha_solicitud, fecha_llegada, valor_compra, fecha_desincorporacion, id_motivo_desincorporacion, responsable_desincorporacion, manera_desincorporacion, fecha_valor_actual, valor_actual, valor_vida_util, tiene_valor_financiero, plaqueta_identificacion, 
					(SELECT MAX(id_estructura_arbol) FROM estructura_arbol WHERE id_arbol = 1 AND usuario_id = ".Yii::$app->user->id."), id_parte_marca, $id_calidad_repuesto
				FROM activo WHERE id_activo = $id_activo;
	    	";
	    	Yii::$app->db->createCommand($insert_activo)->execute();

			// Validar que tengo los datos de la marca completos
			$select_parte_marca= "SELECT id_parte_marca FROM activo WHERE id_activo = $id_activo";
			$partemarca = Yii::$app->db->createCommand($select_parte_marca)->queryAll()[0]['id_parte_marca'];
			// echo "<pre>";print_r($partemarca);
			if(!$partemarca){
				return 2;
			}else{
				$insert_marca_activo = "
					INSERT INTO marca_activo(
					   id_marca
					  ,id_activo
					  ,id_parte_marca
					  ,id_calidad_repuesto
					  ,valor_activo
					  ,usuario_id
					  ,fecha_creacion
					  ,activate
					) VALUES (
					   (SELECT marca FROM activo WHERE id_activo = $id_activo) -- id_marca - IN int(11)
					  ,(SELECT max(id_activo) FROM activo WHERE usuario_id = ".Yii::$app->user->id.")  -- id_activo - IN int(11)
					  ,(SELECT id_parte_marca FROM activo WHERE id_activo = $id_activo) -- id_parte_marca - IN int(11)
					  ,$id_calidad_repuesto -- id_calidad_repuesto - IN int(11)
					  ,(
							SELECT 
								CASE 
									WHEN valor_compra THEN valor_compra 
									WHEN valor_actual THEN valor_actual 
									ELSE 0 
								END 
							FROM activo WHERE id_activo = $id_activo
					  ) -- valor_activo - IN int(11)
					  ,".Yii::$app->user->id." -- usuario_id - IN int(11)
					  ,now() -- fecha_creacion - IN timestamp
					  ,(SELECT activate FROM activo WHERE id_activo = $id_activo) -- activate - IN tinyint(1)
					)
				";
				Yii::$app->db->createCommand($insert_marca_activo)->execute();
			}

			/* PARAMETRIZACION Y ASIGNACION BODEGA*/
			$insert_activo_bodega = "
				INSERT INTO bodega_activo(
				   id_activo
				  ,codigo
				  ,id_bodega
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				)

				SELECT 
				   (SELECT max(id_activo) FROM activo WHERE activate = 1 AND usuario_id = ".Yii::$app->user->id.")
				  ,'$codigo'
				  ,(SELECT id_bodega FROM bodega WHERE id_estructura_arbol IN (SELECT id_estructura_arbol FROM estructura_arbol WHERE id_arbol = 2 AND estructura_arbol_padre_id = 0))
				  ,".Yii::$app->user->id."
				  ,now()
				  ,activate
				FROM `activo` 
				WHERE id_activo IN ($id_activo)
			";
			Yii::$app->db->createCommand($insert_activo_bodega)->execute();

	    	$insert_function_activo = "
				INSERT INTO funcion_activo(
				   id_funcion_activo
				  ,id_funcion
				  ,id_activo
				  ,descripcion
				  ,codigo
				  ,placa
				  ,fecha_creacion
				) 
				SELECT id_funcion_activo, id_funcion, 
					(SELECT max(id_activo) FROM activo WHERE activate = 1 AND usuario_id = ".Yii::$app->user->id.") AS id_activo, 
					descripcion, '$codigo' AS codigo, placa, 
					now() AS fecha_creacion 
				FROM funcion_activo
				WHERE id_activo = $id_activo;
	    	";
	    	Yii::$app->db->createCommand($insert_function_activo)->execute();

	    	$insert_variable_control_activo = "
				INSERT INTO variable_control_activo(
				   id_variable_control
				  ,id_activo
				  ,codigo
				  ,placa
				  ,valor_variable
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				  ,num_variable
				  ,ied_estimado_diario
				  ,valor_max_diario
				)
				SELECT id_variable_control, 
					(SELECT max(id_activo) FROM activo WHERE activate = 1 AND usuario_id = ".Yii::$app->user->id.") AS id_activo,  
					'$codigo' AS codigo, placa, valor_variable, ".Yii::$app->user->id." AS usuario_id, now() AS fecha_creacion, 
					activate, num_variable, ied_estimado_diario, valor_max_diario
				FROM variable_control_activo
				WHERE id_activo = $id_activo;
	    	";
	    	Yii::$app->db->createCommand($insert_variable_control_activo)->execute();

	    	$insert_activo_activo_atributo = "
				INSERT INTO activo_activo_atributo(
				   id_activo_atributo
				  ,valor
				  ,creador
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				  ,id_activo
				)
				SELECT 
					id_activo_atributo, valor, creador, ".Yii::$app->user->id." AS usuario_id, now() AS fecha_creacion, activate, 
					(SELECT max(id_activo) FROM activo WHERE activate = 1 AND usuario_id = ".Yii::$app->user->id.") AS id_activo
				FROM activo_activo_atributo
				WHERE id_activo = $id_activo;
	    	";
	    	Yii::$app->db->createCommand($insert_activo_activo_atributo)->execute();

	    	$insert_empleado_activo = "
				INSERT INTO empleado_activo(
				   id_empleado
				  ,id_activo
				  ,codigo
				  ,placa
				  ,actividad
				  ,usuario_id
				  ,fecha_creacion
				  ,activate
				)
				SELECT id_empleado, 
					(SELECT max(id_activo) FROM activo WHERE activate = 1 AND usuario_id = ".Yii::$app->user->id.") AS id_activo,
					'$codigo' AS codigo,
					placa, actividad, 
					".Yii::$app->user->id." AS usuario_id,
					now() AS fecha_creacion, activate 
				FROM empleado_activo
				WHERE empleado_activo.activate = 1 AND id_activo = $id_activo;
	    	";
	    	Yii::$app->db->createCommand($insert_empleado_activo)->execute();

	    	$insert_documento = "";
	    	$transaction->commit();
	    	return 0;
        } catch (Exception $e) {
        	$transaction->rollback();
        	Yii::error("No se pudo crear la parte: " . print_r($e->getErrors(), true), "error", "application.controller.ParteController");
            return 1;
        } 
    }

	// Se consulta usuarios que han cambiado de estado una orden de trabajo
	// Orden de compra desarrollo SOLTI
	public function UltimosEstadosOrden($id_orden = null){
        $select = "
		/*
			SELECT 
				orden_trabajo_estado.id_estado,
				CASE WHEN orden_trabajo_estado.id_estado = ".Yii::$app->params['estado_planeacion']." THEN 'Planeador'
				WHEN orden_trabajo_estado.id_estado = ".Yii::$app->params['estado_ejecucion']." THEN 'Ejecutor'
				WHEN orden_trabajo_estado.id_estado = ". Yii::$app->params['estado_cierre']." THEN 'Cierre' END,
				CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido)) AS empleado,
				empleado.firma,
				CASE WHEN (select id_estado from orden_trabajo_estado where id_orden_trabajo = $id_orden and activate = 1 and id_estado IN (".implode(',',Yii::$app->params['estado_orden_compra_aprobada']).")) THEN 1 END AS aprobada
			FROM orden_trabajo_estado 
			INNER JOIN usuario_empleado on orden_trabajo_estado.usuario_id = usuario_empleado.id
			INNER JOIN empleado ON empleado.id_empleado = usuario_empleado.id_empleado
			WHERE 
			orden_trabajo_estado.id_orden_trabajo = $id_orden AND
			orden_trabajo_estado.fecha_creacion IN (
				-- ESTADO PLANEACION
				SELECT fecha_creacion FROM orden_trabajo_estado WHERE fecha_creacion = 
				(SELECT max(fecha_creacion) FROM orden_trabajo_estado WHERE id_orden_trabajo = $id_orden AND id_estado = ".Yii::$app->params['estado_planeacion'].")
				union
				--  ESTADO EJECUCION
				SELECT fecha_creacion FROM orden_trabajo_estado WHERE fecha_creacion = 
				(SELECT max(fecha_creacion) FROM orden_trabajo_estado WHERE id_orden_trabajo = $id_orden AND id_estado = ".Yii::$app->params['estado_ejecucion'].")
				union
				-- ESTADO CIERRE
				SELECT fecha_creacion FROM orden_trabajo_estado WHERE fecha_creacion = 
				(SELECT max(fecha_creacion) FROM orden_trabajo_estado WHERE id_orden_trabajo = $id_orden AND id_estado = ". Yii::$app->params['estado_cierre'].")
			)
		*/
			SELECT
				ord_tra_est.id_estado
				, CASE WHEN ord_tra_est.id_estado = ".Yii::$app->params['estado_planeacion']." THEN 'Planeador'
					WHEN ord_tra_est.id_estado = ".Yii::$app->params['estado_ejecucion']." THEN 'Ejecutor'
					WHEN ord_tra_est.id_estado = ". Yii::$app->params['estado_cierre']." THEN 'Cierre' END
				, CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido)) AS empleado
				, empleado.firma
				, CASE WHEN (select id_estado from orden_trabajo_estado where id_orden_trabajo = $id_orden and activate = 1 and id_estado IN (".implode(',',Yii::$app->params['estado_orden_compra_aprobada']).")) THEN 1 END AS aprobada
			FROM (
				SELECT id_orden_trabajo, id_estado, MAX(fecha_creacion) AS fecha_creacion
				FROM orden_trabajo_estado 
				WHERE id_orden_trabajo = $id_orden AND id_estado IN (
					".Yii::$app->params['estado_planeacion'].",	-- ESTADO PLANEACION
					".Yii::$app->params['estado_ejecucion'].",	-- ESTADO EJECUCION
					".Yii::$app->params['estado_cierre']."		-- ESTADO CIERRE
				)
				GROUP BY id_orden_trabajo, id_estado
			) AS ultimas_fechaxestado
			INNER JOIN orden_trabajo_estado AS ord_tra_est ON ord_tra_est.id_orden_trabajo = ultimas_fechaxestado.id_orden_trabajo 
				AND ord_tra_est.id_estado = ultimas_fechaxestado.id_estado
				AND ord_tra_est.fecha_creacion = ultimas_fechaxestado.fecha_creacion
			INNER JOIN usuario_empleado on ord_tra_est.usuario_id = usuario_empleado.id
			INNER JOIN empleado ON empleado.id_empleado = usuario_empleado.id_empleado
		";
		// echo "<pre>$select";
        return Yii::$app->db->createCommand($select)->queryAll();
	}

	/*
	* la variable $ids trae los ids de los nodos para consultar solo sus hijos,
	*/
    public function estructuraArbol($arbol = null, $fuente = null, $mod = null, $ids = null){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

		set_time_limit(0);
		ini_set('memory_limit','1024M');

    	if(!isset($arbol) && empty($arbol))
    		return false;

    	$cond_arbol = " AND arb.tipo = '$arbol'";

    	$campo_bod = '';$inner_bod = '';$campo_ubi = '';$campo_act = '';$campo_activar = '';

		$inner_taxo = '';
		$cond_taxo = '';
		if($arbol == 'TAXONOMIA'){
			$inner_taxo = '
				LEFT JOIN parte ON (
				  (CASE WHEN est_arb.id_estructura_arbol_clon IS NULL THEN est_arb.id_estructura_arbol ELSE est_arb.id_estructura_arbol_clon END) = parte.id_estructura_arbol
				)
			';
			
			
			
    		$inner_bod = '
    			LEFT JOIN bodega AS bog ON bog.id_estructura_arbol = est_arb.id_estructura_arbol AND bog.id_arbol = est_arb.id_arbol
    			LEFT JOIN activo ON activo.id_estructura_arbol = est_arb.id_estructura_activo
    		';
			
			
			
			$cond_taxo = ' AND (parte.activate = 1 OR parte.activate IS NULL)';
		}

    	if($arbol == 'BODEGA'){
    		$campo_bod = ", CASE WHEN bog.id_bodega IS NOT NULL AND bog.activate = 1 THEN 1 ELSE 0 END AS bodega_fisica";
			$campo_ubi = ", CASE 
				WHEN bog.ubicacion_bodega <> 1 AND (bog.id_bodega IS NOT NULL AND bog.activate = 1) THEN 0
				WHEN bog.ubicacion_bodega IS NULL AND bog.id_bodega IS NULL AND bog.activate IS NULL THEN 0 
				ELSE 1 END AS ubicacion";
			$campo_act = ", CASE WHEN (select id_arbol from arbol where tipo = 'ACTIVO') = est_arb.id_arbol THEN 1 ELSE 0 END AS es_activo";

			$campo_activar = ", CASE WHEN activo.id_activo IS NULL THEN '1' END AS activar";

    		$inner_bod = '
    			LEFT JOIN bodega AS bog ON bog.id_estructura_arbol = est_arb.id_estructura_arbol AND bog.id_arbol = est_arb.id_arbol
    			LEFT JOIN activo ON activo.id_estructura_arbol = est_arb.id_estructura_activo
    		';

    		if($mod == 'cr' || $mod == 'ac'){
				$cond_arbol = " AND arb.tipo IN ('BODEGA','ACTIVO')";
    		}
    	}

    	$cond = '';
    	if(isset($ids) && !empty($ids))
    		$cond = "AND est_arb.estructura_arbol_padre_id IN($ids)";

		$order = 'ORDER BY est_arb.id_estructura_activo, est_arb.orden_activo';
		if($arbol <> 'ACTIVO')	
			$order = ' ORDER BY est_arb.estructura_arbol_padre_id, est_arb.orden';

		$campo_id_activo = '';$inner_activo = '';$when_activo = '';
		if($arbol == 'ACTIVO'){
			$when_activo = 'WHEN activo.id_estructura_arbol IS NOT NULL THEN est_arb.id_estructura_activo';
			$campo_id_activo = ", activo.id_activo AS id_activo, activo.activate";
			$inner_activo = 'LEFT JOIN activo ON activo.id_estructura_arbol = est_arb.id_estructura_arbol';
			
			
			
    		$inner_bod = '
    			LEFT JOIN bodega AS bog ON bog.id_estructura_arbol = est_arb.id_estructura_arbol AND bog.id_arbol = est_arb.id_arbol
    			LEFT JOIN activo AS act ON act.id_estructura_arbol = est_arb.id_estructura_activo
    		';
			
			
			
			
			
		}

		$temp = "
			set innodb_lock_wait_timeout=100;
			DROP TEMPORARY TABLE IF EXISTS temp_table_clones;
			CREATE TEMPORARY TABLE IF NOT EXISTS `temp_table_clones`  (
			  `id_estructura_arbol` integer(11) NULL,
			  `id_estructura_arbol_clon` integer(11) NULL,
			  INDEX `indice_temp_table_clones`(`id_estructura_arbol_clon`)
			);

			INSERT INTO temp_table_clones (id_estructura_arbol, id_estructura_arbol_clon)
			SELECT DISTINCT
				id_estructura_arbol, id_estructura_arbol_clon
			FROM estructura_arbol
			INNER JOIN arbol ON arbol.id_arbol = estructura_arbol.id_arbol AND arbol.activate = 1 
				AND id_empresa = ".Yii::$app->user->identity->id_empresa." AND tipo = '$arbol'
			WHERE estructura_arbol.activate = 1;
		";
		// exit("<pre>".$temp);
		Yii::$app->db->createCommand($temp)->execute();
        $select = "
            SELECT 
				est_arb.id_estructura_arbol AS id,
				upper(est_arb.nombre) AS nombre,
				-- est_arb.estructura_arbol_padre_id AS elemento_padre_id,

/*
				CASE 
				$when_activo
				WHEN '".$arbol."' = 'BODEGA' OR '".$arbol."' = 'TAXONOMIA' THEN
					CASE WHEN '".$arbol."' = 'BODEGA' AND (select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0) = est_arb.estructura_arbol_padre_id
					THEN (select id_estructura_arbol from estructura_arbol where id_arbol = (SELECT id_arbol FROM arbol WHERE tipo = 'BODEGA') and estructura_arbol_padre_id = 0)
					ELSE  est_arb.estructura_arbol_padre_id END 
				WHEN '".$arbol."' = 'CENTRO COSTOS' THEN estructura_arbol_padre_id
				ELSE 
					est_arb.id_estructura_activo 
				END 
				AS elemento_padre_id,
*/
				
				

				CASE 
				$when_activo
				WHEN '".$arbol."' = 'BODEGA' OR '".$arbol."' = 'TAXONOMIA' THEN
					CASE 
						WHEN 
							(select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0) = est_arb.estructura_arbol_padre_id
							THEN 
							--	concat('1-',(select id_estructura_arbol from estructura_arbol where id_arbol = (SELECT id_arbol FROM arbol WHERE tipo = 'BODEGA') and estructura_arbol_padre_id = 0))
							(select id_estructura_arbol from estructura_arbol where id_arbol = (SELECT id_arbol FROM arbol WHERE tipo = 'BODEGA') and estructura_arbol_padre_id = 0)
						WHEN 
							(CASE WHEN (select id_arbol from arbol where tipo = 'ACTIVO') = est_arb.id_arbol THEN 1 ELSE 0 END) = 1
							AND (CASE WHEN bog.id_bodega IS NOT NULL AND bog.activate = 1 THEN 1 ELSE 0 END) = 0
							AND (select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0) <> est_arb.id_estructura_activo
						THEN
							--	concat('2-',est_arb.id_estructura_activo)
							est_arb.id_estructura_activo
						ELSE
							--	concat('3-',est_arb.estructura_arbol_padre_id)
							est_arb.estructura_arbol_padre_id
					END
				ELSE 
				  est_arb.id_estructura_activo 
				END elemento_padre_id,
				est_arb.icono AS icon,
				est_arb.id_estructura_arbol_clon AS data_clonado,
				CASE WHEN est_arb.id_estructura_arbol_clon IS NOT NULL THEN est_arb.id_estructura_arbol_clon
				ELSE
				(SELECT est_arb.id_estructura_arbol FROM temp_table_clones WHERE temp_table_clones.id_estructura_arbol_clon IN (est_arb.id_estructura_arbol) LIMIT 1)
				END id_estructura_arbol_clon
				$campo_bod
				$campo_ubi
				$campo_act
				$campo_activar
				$campo_id_activo
				, est_arb.activate AS estado_activo
            FROM estructura_arbol AS est_arb
            INNER JOIN arbol AS arb ON arb.id_arbol = est_arb.id_arbol AND arb.activate = 1 AND arb.id_empresa = ".Yii::$app->user->identity->id_empresa." $cond_arbol

            $inner_bod 

			$inner_activo

			$inner_taxo

            WHERE 
            -- est_arb.activate = 1  and
            -- VALIDAR SOLO ACTIVOS QUE SEAN BODEGAS
			CASE WHEN
			  (CASE WHEN (select id_arbol from arbol where tipo = 'ACTIVO') = est_arb.id_arbol THEN 1 ELSE 0 END) = 0 THEN est_arb.activate = 1 
			ELSE 1=1 
			END
            $cond AND (est_arb.temporal = 0 or est_arb.temporal is null)
			AND est_arb.id_estructura_arbol <> ".Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']."
			AND CASE WHEN '".$arbol."' = 'BODEGA' THEN est_arb.id_estructura_arbol <> (select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0) ELSE 1=1 END
			AND case when arb.id_arbol = 1 then est_arb.id_estructura_activo IS NOT NULL  else 1 = 1 end

			$cond_activo

			$cond_taxo

 			$order 
        "; 
		// exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];

        $letras = array (1=>'A',2=>'B',3=>'C',4=>'D',5=>'E',6=>'F',7=>'F',8=>'D',9=>'C',0=>'A');

        foreach ($result as $key => $value) {
			// // Guardar taxonomia de la nodo por primera vez
			// EstructuraArbol::updateAll(['taxonomia' => implode('| ',array_reverse($this->taxonomiaNodo($value['id'])))], 'id_estructura_arbol = '.$value['id']);

            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['id_activo'] = $value['id_activo'];
            $sub_data['state'] = ['disabled' => false];

            if(isset($value['id_estructura_arbol_clon']) && !empty($value['id_estructura_arbol_clon'])){
				$suma = 0;
				foreach (str_split($value['nombre']) as $pos => $char){
					$suma+=ord($char);
				}
				$value['id_estructura_arbol_clon'] = substr(($value['id_estructura_arbol_clon']*$suma), 0, 4);

				$arr1 = str_split($value['id_estructura_arbol_clon']);
				$color = '#';
				foreach ($arr1 as $pos => $val_pos){
					$color.= $letras[$val_pos].$val_pos;
				}

				$title = '';$border = 0;
				if(empty($value['data_clonado'])){
					$title = 'Original';
					$border = '1px dashed #000';
				}
            	$sub_data['a_attr'] = [
            				"style" => "background-color: $color; font-weight: bold; border: $border;", 
            				"title" => $title,
            			];
            	// $sub_data['a_attr'] = ["style" => "color: ".$color."; font-weight: bold;"];
            }else{
            	$sub_data['a_attr'] = [];
            }

            if($arbol == 'BODEGA'){
            	$sub_data['es_activo'] = $value['es_activo'];
            	$sub_data['bodega_fisica'] = $value['bodega_fisica'];
            	if($fuente == 'd'){
					if($value['bodega_fisica'] == 1)
						$sub_data['state'] = ['disabled' => false];
					else
					    $sub_data['state'] = ['disabled' => true];

            		if($value['ubicacion'] == 1 && $value['bodega_fisica'] == 1){
						$sub_data['state'] = ['disabled' => true];
            		}

					// Esta sin parametrizar y es bodega
					if($value['bodega_fisica'] == 0 && $value['es_activo'] == 0){
						$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'].' text-danger';
						$sub_data['state'] = ['disabled' => true];
					}else{
						// Esta parametrizada y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 0){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
						}

						// Esta sin parametrizar y es activo
						if($value['bodega_fisica'] == 0 && $value['es_activo'] == 1){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'].' text-danger';
							$sub_data['state'] = ['disabled' => true];
						}

						// Esta parametrizado y es activo
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 1){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];
						}

						// Si esta parametrizado es ubicacion y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 0 && $value['ubicacion'] == 1 && $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'].' text-primary';
							$sub_data['state'] = ['disabled' => true];
						}

						// Si esta parametrizado es ubicacion y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 1 && $value['ubicacion'] == 1 &&  $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'].' text-primary';
							$sub_data['state'] = ['disabled' => true];
						}
					}	
            	}else{
            		// Condicion para dejar habilitado solo el activo principal en la asignacion de activo a bodega
					if($mod == 'ac'){
						$sub_data['state'] = ['disabled' => false];
						if($value['activar'] <> 1 && $fuente == 'b'){
							$sub_data['state'] = ['disabled' => true];
						}
					}

					// Esta sin parametrizar y es bodega
					if($value['bodega_fisica'] == 0 && $value['es_activo'] == 0 && $fuente == 'b'){
						$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'].' text-danger';
					}else{
						// Esta parametrizada y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 0 && $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'];
						}

						// Esta sin parametrizar y es activo
						if($value['bodega_fisica'] == 0 && $value['es_activo'] == 1 && $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'].' text-danger';
						}

						// Esta parametrizado y es activo
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 1 && $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'];
						}

						// Si esta parametrizado es ubicacion y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 0 && $value['ubicacion'] == 1 && $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['bodega'].' text-primary';
						}

						// Si esta parametrizado es ubicacion y es bodega
						if($value['bodega_fisica'] == 1 && $value['es_activo'] == 1 && $value['ubicacion'] == 1 &&  $fuente == 'b'){
							$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['activo'].' text-primary';
						}
					}
            	}

				// $sub_data['state'] = ['disabled' => false];
				// Cuando la peticion viene desde el formulario de parametrizacion bodegas no se inactiva la bodega
				if(($value['id'] == Yii::$app->params['bodega_desecho']['id_estructura_arbol'] || $value['id'] == Yii::$app->params['bodega_transito_taller']['id_estructura_arbol']) && $fuente <> 'd' && $mod <> 'ac'){
					$sub_data['state'] = ['disabled' => true];
				}
            }

            if($arbol == 'TAXONOMIA'){
            	$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['taxonomia'];
            }

			if($value['estado_activo'] == 0){
				$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo'];
				$sub_data['state'] = ['disabled' => true];
            	$sub_data['a_attr'] = [
            				"style" => "background: #840002; color: #FFFFFF",
            				"title" => 'Nodo inactivo',
            			];
			}

            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}

		$drop_temp = "DROP TEMPORARY TABLE IF EXISTS temp_table_clones;";
		Yii::$app->db->createCommand($drop_temp)->execute();

        return $data;
    }

    public function estructuraMenu($perfil = null){
        $select = "
			SELECT * FROM (
				SELECT 
					ele_men.id_elemento AS id,
					upper(ele_men.nombre) AS nombre,
					ele_men.elemento_padre_id,
					CASE WHEN ele_men.elemento_padre_id = 1 THEN 'glyphicon glyphicon-th-list'
					WHEN (ele_men.elemento_padre_id <> 1 AND url IS NULL) THEN 'glyphicon glyphicon-list'
					WHEN (ele_men.elemento_padre_id <> 1 AND url IS NOT NULL) THEN 'glyphicon glyphicon-list-alt'
					ELSE 'glyphicon glyphicon-remove'
					END AS icon,
					ele_men.orden
				FROM elemento_menu AS ele_men
				LEFT JOIN formulario AS form ON form.id_elemento = ele_men.id_elemento AND form.activate = 1 
				WHERE ele_men.activate = 1 and ele_men.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND menu = 1
				AND (form.id_empresa = ".Yii::$app->user->identity->id_empresa." OR form.id_empresa IS NULL)

				UNION

				-- PERMISOS POR ELEMENTO MENU TOMANDO COMO BASE EL PERFIL SUPERADMINISTRADOR
				SELECT 
					CONCAT('P-',permiso.id_permiso,'-',ele_men.id_elemento) AS id,
					upper(permiso.nombre) AS nombre,
					ele_men.id_elemento AS elemento_padre_id,
					'glyphicon glyphicon-thumbs-up' AS icon,
					permiso.id_permiso AS orden
				FROM elemento_menu AS ele_men
				INNER JOIN perfil_elemento_menu_permiso AS per_per ON ele_men.id_elemento = per_per.id_elemento 
					AND per_per.id_perfil = 1
				INNER JOIN permiso ON permiso.id_permiso = per_per.id_permiso
				LEFT JOIN formulario AS form ON form.id_elemento = ele_men.id_elemento AND form.activate = 1 
				WHERE ele_men.url IS NOT NULL AND ele_men.url <> '' 
				-- AND ele_men.elemento_padre_id <> 1 
				AND ele_men.activate = 1 AND ele_men.menu = 1 AND ele_men.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." --  AND ele_men.id_elemento = 3
				AND (form.id_empresa = ".Yii::$app->user->identity->id_empresa." OR form.id_empresa IS NULL)
			) AS consulta
			ORDER BY elemento_padre_id, orden
        "; 
		// exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = str_replace('<BR/>', " " ,$value['nombre']);
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];


            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }
		// echo "<pre>";print_r($data);die;
        return $data;
    }

    public function activosTaxonomia(){
		$query = (new Query())
	        ->select([
	        	'id_activo' => 'act.id_activo',
	        	'codigo' => 'act.codigo',
	        	'nombre' => 'act.nombre',
	        ])
	        ->from('activo AS act')
			->andFilterWhere(['=', 'act.id_version_pesv', Yii::$app->user->identity->id_version_pesv])
	        ->andFilterWhere(['=', 'act.activate', 1])
	        ->orderBy('act.nombre');
	    return $query->all();
    }

    public function estructuraArbolTareas($ids_tarea = null, $ids_padre = null, $id_orden_trabajo = null){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

    	$cond_tarea = '';
    	if(isset($ids_tarea) && !empty($ids_tarea)){
    		$cond_tarea = "AND tarea_politica.id_tarea_politica IN($ids_tarea)";
		}

		$select_raiz = '';
		if(empty($ids_tarea) && empty($ids_padre)){
			$select_raiz = "
				UNION
				SELECT 
					1 AS id,
					1 AS id_tarea_teorica,
					'TAXONOMÍA TAREAS ".Yii::$app->user->identity->empresa."' AS nombre,
					NULL elemento_padre_id,
					NULL id_parte,
					'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['tarea']."' AS icon
			";
		}

    	$cond_padre = '';
    	if(isset($ids_padre) && !empty($ids_padre))
    		$cond_padre = "AND tarea_politica.tarea_politica_padre_id IN($ids_padre)";
		
    	if($ids_padre == -1)
    		$cond_padre = "AND (tarea_politica.tarea_politica_padre_id IS NULL OR tarea_politica.tarea_politica_padre_id = 1)";	

		$campo_actividad = '';$join_ejecucion = '';
		if(isset($id_orden_trabajo) && !empty($id_orden_trabajo)){
			$join_ejecucion = "
			  LEFT JOIN tarea_ejecucion ON tarea_politica.id_tarea_politica = tarea_ejecucion.id_tarea_politica 
				AND tarea_ejecucion.id_orden_trabajo = $id_orden_trabajo
				AND tarea_ejecucion.activate = 1
			  LEFT JOIN causa_parada_tarea_tarea ON causa_parada_tarea_tarea.id_tarea_ejecucion = tarea_ejecucion.id_tarea_ejecucion
			";
			$campo_actividad = ', causa_parada_tarea_tarea.id_causa_parada_tarea';
		}

        $select = "
			SELECT 
				tarea_politica.id_tarea_politica AS id,
				tarea_politica.id_tarea_teorica,
				CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS nombre,
				CASE WHEN tarea_politica.tarea_politica_padre_id THEN tarea_politica.tarea_politica_padre_id 
				ELSE 1 END AS elemento_padre_id,
				tarea_teorica.id_parte,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['tarea']."' AS icon
				$campo_actividad
			FROM tarea_politica
			INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica AND tarea_teorica.activate = 1
			-- INNER JOIN tarea_politica AS padre ON padre.id_tarea_politica = tarea_politica.id_tarea_politica
			LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			$join_ejecucion
			WHERE tarea_politica.activate = 1 $cond_tarea $cond_padre
			$select_raiz
			ORDER BY elemento_padre_id, id_tarea_teorica
        "; // exit("<pre>".$select);

        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['id_parte'] = $value['id_parte'];
            $sub_data['a_attr'] = [];
			
			$style = ''; $title = '';
			if(isset($value['id_causa_parada_tarea']) && !empty($value['id_causa_parada_tarea'])){
				if($value['id_causa_parada_tarea'] == Yii::$app->params['causa_parada_tarea_finalizada']){
					$style = "background-color: #5cb85c; font-weight: bold; border: 0px; color: #fff";
					$title = 'TAREA FINALIZADA';
				}else{
					if($value['id_causa_parada_tarea'] == Yii::$app->params['causa_parada_tarea_inicializada']){
						$style = "background-color: #f0ad4e; font-weight: bold; border: 0px; color: #fff";
						$title = 'TAREA EN EJECUCIÓN';
					}else{
						$style = "background-color: #337ab7; font-weight: bold; border: 0px; color: #fff";
						$title = 'TAREA PARADA';
					}
				}

				$sub_data['a_attr'] = [
							"style" => $style, 
							"title" => $title,
						];
			}
			
            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {			
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}

        return $data;
    }

    // private $nodos;
	public function hijosNodoTarea($id_estructura_arbol = null){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

        $select = "
			SELECT 
				tarea_politica.id_tarea_politica AS id,
				tarea_politica.id_tarea_teorica,
				CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS nombre,
				CASE WHEN tarea_politica.tarea_politica_padre_id THEN tarea_politica.tarea_politica_padre_id  ELSE 1 END AS parent_id,
				'glyphicon glyphicon-list-alt' AS icon
			FROM tarea_politica
			INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica AND tarea_teorica.activate = 1
			-- INNER JOIN tarea_politica AS padre ON padre.id_tarea_politica = tarea_politica.id_tarea_politica
			LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
			LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
			WHERE tarea_politica.activate = 1
			UNION
			SELECT 
				1 AS id,
				1 AS id_tarea_teorica,
				'TAXONOMÍA TAREAS' AS nombre,
				NULL parent_id,
				'glyphicon glyphicon-list-alt' AS icon
			ORDER BY parent_id, id_tarea_teorica
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
		// echo "<pre>";print_r($result);die;
		$ramas = $this->buildTree($result, $id_estructura_arbol);

		$data = [
			'ids' => trim($this->nodos, ','),
			'ramas' => $ramas,
		];

        return $data;
    }	

	// Se busca todos los clones apartir de un nodo seleccionado en el arbol de partes
	public function taxonomiaNodoClones($id_estructura_arbol = null){
        $select = "
			WITH RECURSIVE estructura_hijos AS (
				-- Punto inicial: seleccionamos el registro de inicio
				SELECT 
					id_estructura_arbol
					, id_estructura_arbol_clon AS estructura_arbol_padre_id
					, nombre
				FROM estructura_arbol
				WHERE estructura_arbol.activate=1 AND id_estructura_arbol = $id_estructura_arbol -- Cambia este ID según sea necesario

				UNION ALL

				-- Unión de los registros relacionados con el clon
				SELECT 
					ea.id_estructura_arbol
					, ea.id_estructura_arbol_clon AS estructura_arbol_padre_id
					, ea.nombre
				FROM estructura_arbol ea
				INNER JOIN estructura_hijos eh 
					ON ea.id_estructura_arbol_clon = eh.id_estructura_arbol AND eh.activate=1
				WHERE estructura_arbol.activate=1 AND 
			)
			SELECT * 
			FROM estructura_hijos;
		"; // exit("<pre>".$select);
        return $result = Yii::$app->db->createCommand($select)->queryAll();
	}

    public function estructuraArbolCargos(){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

        $select = "
			SELECT 
				id_cargo AS id,
				codigo,
				upper(nombre) AS nombre,
				CASE WHEN cargo_padre_id <> 0 THEN cargo_padre_id 
				ELSE -1 END AS elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['cargo']."' AS icon
			FROM cargo
			WHERE activate = 1
			UNION
			SELECT 
				-1 AS id,
				'TAXONO' AS codigo,
				'TAXONOMÍA CARGOS' AS nombre,
				NULL elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['cargo']."' AS icon
			ORDER BY elemento_padre_id, id
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['codigo'].' - '.$value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['a_attr'] = [];
            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {			
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}
        return $data;
    }

    public function estructuraArbolCuentaContable(){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

        $select = "
			SELECT 
				id_cuenta_contable AS id,
				codigo,
				upper(cuenta_contable.nombre) AS nombre,
				CASE WHEN cuenta_contable_padre_id <> 0 THEN cuenta_contable_padre_id 
				ELSE -1 END AS elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['cuentacontable']."' AS icon
			FROM cuenta_contable
			UNION
			SELECT 
				-1 AS id,
				'TAXONO' AS codigo,
				'TAXONOMÍA CUENTAS CONTABLES' AS nombre,
				NULL elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['cuentacontable']."' AS icon
			ORDER BY elemento_padre_id, id
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['codigo'].' - '.$value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['a_attr'] = [];
            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {			
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}
        return $data;
    }

    public function estructuraArbolCentroCosto(){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

        $select = "
			SELECT 
				id_ubicacion AS id,
				codigo,
				upper(nombre) AS nombre,
				CASE WHEN ubicacion_padre_id <> 0 THEN ubicacion_padre_id 
				ELSE -1 END AS elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['ubicacion']."' AS icon
			FROM ubicacion
			UNION
			SELECT 
				-1 AS id,
				'TAXONO' AS codigo,
				'TAXONOMÍA CENTROS COSTOS' AS nombre,
				NULL elemento_padre_id,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['ubicacion']."' AS icon
			ORDER BY elemento_padre_id, id
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['codigo'].' - '.$value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];
            $sub_data['a_attr'] = [];
            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}
        return $data;
    }

    public function activosAsocio(){
		$query = (new Query())
	        ->select([
	        	'id_activo' => 'act.id_activo',
	        	'codigo' => 'act.codigo',
	        	'nombre' => 'act.nombre',
	        ])
	        ->from('activo AS act')
            ->join('LEFT JOIN', 'estructura_arbol', 'estructura_arbol.id_estructura_arbol = act.id_estructura_arbol AND
					estructura_arbol.estructura_arbol_padre_id IN (
				    	select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0
					) AND estructura_arbol.activate = 1'
			)
			->andFilterWhere(['=', 'act.id_version_pesv', Yii::$app->user->identity->id_version_pesv])
	        ->andFilterWhere(['=', 'act.activate', 1])
	        ->orderBy('act.nombre');
	    return $query->all();
    }

    /*
	* Se obtiene informacion sobre los activos (llantas)
	* Este metodo se usa modulo control activos
    */
    public function informacionactivoinspeccion($id_activo){
        $query = "
			SELECT
				(
					select marca.nombre from marca_activo 
					inner join marca ON marca.id_marca = marca_activo.id_marca
					where marca_activo.id_activo = activo.id_activo and marca_activo.fecha_creacion = (
					  select min(fecha_creacion) from marca_activo
					  where marca_activo.id_activo = activo.id_activo
					)
				) AS marca_nueva
				, clase_activo.nombre AS clase_parte
				,(
					select marca.nombre from marca_activo 
					inner join marca ON marca.id_marca = marca_activo.id_marca
					where marca_activo.id_activo = activo.id_activo and marca_activo.fecha_creacion = (
					  select max(fecha_creacion) from marca_activo
					  where marca_activo.id_activo = activo.id_activo
					)
				) AS marca_temporal
				, modelo.nombre AS modelo
				, calidad_repuesto.nombre AS calidad_repuesto
				, bodega_activo.posicion_absoluta
				,(
					CASE 
					  WHEN ultimas_medidas.valor_desgaste IS NULL THEN parte_marca.valor_nuevo
					  WHEN ultimas_medidas.valor_desgaste IS NOT NULL THEN ultimas_medidas.valor_desgaste
					  ELSE ''
					END 
				) AS ultima_profundidad
				, tipo_eje.nombre AS tipo_eje
				, parte_marca_tipo_eje.valor AS presion_recomendada
			FROM activo
			INNER JOIN parte_marca ON activo.id_parte = parte_marca.parte_id AND parte_marca.id_parte_marca = activo.id_parte_marca
			LEFT JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
			LEFT JOIN parte_marca_relacion_tmaestra ON parte_marca_relacion_tmaestra.id_parte_marca = activo.id_parte_marca
			LEFT JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = parte_marca_relacion_tmaestra.id_calidad_repuesto
			LEFT JOIN clase_activo ON clase_activo.id_clase_activo = parte_marca.id_clase_activo
			LEFT JOIN parte_marca_tipo_eje ON parte_marca_tipo_eje.id_parte_marca = parte_marca.id_parte_marca AND parte_marca_tipo_eje.activate = 1
			LEFT JOIN tipo_eje ON tipo_eje.id_tipo_eje = parte_marca_tipo_eje.id_tipo_eje
			LEFT JOIN (
			  SELECT 
				valor_monitoreo_condicion_activo.id_activo,
				valor_monitoreo_condicion_activo.id_sistema_medida,
				valor_monitoreo_condicion_activo.valor_desgaste
			  FROM valor_monitoreo_condicion_activo
			  WHERE valor_monitoreo_condicion_activo.id_activo = $id_activo AND valor_monitoreo_condicion_activo.activate = 1
			) AS ultimas_medidas ON ultimas_medidas.id_activo = activo.id_activo AND ultimas_medidas.id_sistema_medida = parte_marca.unidad_medida_id
			LEFT JOIN bodega_activo ON bodega_activo.id_activo = activo.id_activo AND bodega_activo.activate = 1
			WHERE activo.id_activo = $id_activo
			-- AND tipo_eje.id_tipo_eje = 1
		";
		return Yii::$app->db->createCommand($query)->queryAll();
	}

    public function TransaccionesBodegas(){
        $query = (new Query())
            ->select([
                'id_bodega1' => 'bodega_tipo_transaccion.id_bodega1',
                'id_bodega2' => 'bodega_tipo_transaccion.id_bodega2',
                'id_empleado' => 'bodega_tipo_transaccion.id_empleado',
                'id_tipo_transaccion' => 'bodega_tipo_transaccion.id_tipo_transaccion',
                'nombre_transaccion' => 'tipo_transaccion.nombre',
                'orden_flujo'  => 'tipo_transaccion.orden_flujo',
            ])
            ->from('bodega_tipo_transaccion')
            ->join('INNER JOIN', 'tipo_transaccion', 'tipo_transaccion.id_tipo_transaccion = bodega_tipo_transaccion.id_tipo_transaccion 
      						AND tipo_transaccion.activate = 1 AND tipo_transaccion.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->join('INNER JOIN', 'bodega AS b1', 'b1.id_bodega = bodega_tipo_transaccion.id_bodega1 AND b1.activate = 1 AND b1.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->join('INNER JOIN', 'bodega AS b2', 'b2.id_bodega = bodega_tipo_transaccion.id_bodega1 AND b2.activate = 1 AND b2.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->andFilterWhere(['=', 'bodega_tipo_transaccion.id_empleado', Yii::$app->user->identity->empleado_id])
            ->andFilterWhere(['=', 'bodega_tipo_transaccion.activate', 1])
            ->groupBy('id_bodega1, id_bodega2, id_empleado, id_tipo_transaccion, tipo_transaccion.nombre')
            ->orderBy('tipo_transaccion.nombre ASC');
        $array=[];
        foreach ($query->all() as $key => $value) {
        	$array[] = [
        		'id_bodega1' => $value['id_bodega1'],
        		'id_bodega2' => $value['id_bodega2'],
        		'id_empleado' => $value['id_empleado'],
        		'id_tipo_transaccion' => $value['id_tipo_transaccion'],
        		'nombre_transaccion' => $value['nombre_transaccion'],
        		'orden_flujo' => $value['orden_flujo'],
        	];
        }
        return $array;
    }

    /*
	* Se obtiene los activos asignados a una bodega en su respectivo orden segun el arbol de activos
	* Este metodo se usa modulo control activos
    */
    public function activosBodega($ids_estructura_arbol = null, $offset=null, $limit=null, $activo=null){
		// die($activo);
        $query = (new Query())
            ->select([
                'id_bodega' => 'bod.id_bodega',
                'nombre_bodega' => 'bod.nombre',
                'id_activo' => 'bod_act.id_activo',
                'ubicacion' => 'bod_act.id_ubicacion',
                'codigo' => 'act.codigo',
                'icono' => 'par.icono',
                'activate' => 'act.activate',
				'cant_activos' => "(SELECT count(id_activo) FROM bodega_activo WHERE id_bodega = bod.id_bodega AND bodega_activo.activate = 1)",
				'condicion_operacion' => 'detr.condicion_operacion',
            ])
            ->from('bodega AS bod')
            ->join('LEFT JOIN', 'bodega_activo AS bod_act', 'bod.id_bodega = bod_act.id_bodega AND bod_act.activate = 1')
			->join('LEFT JOIN', 'activo AS act', 'act.id_activo = bod_act.id_activo /*AND CASE WHEN (select count(id_activo) from bodega_activo where id_bodega =  bod.id_bodega) > 0 then act.activate = 1 END*/')
			->join('LEFT JOIN', 'estructura_arbol AS est_arb', 'est_arb.id_estructura_arbol = act.id_estructura_arbol ')
			
			->join('LEFT JOIN', 'detalle_transaccion AS detr', 'detr.id_detalle_transaccion = bod_act.id_detalle_transaccion')

			->join('LEFT JOIN', 'parte AS par', 'par.id_parte = act.id_parte')
			->where('CASE WHEN (select count(id_activo) from bodega_activo where id_bodega =  bod.id_bodega) > 0 AND bod_act.activate IS NOT NULL then bod_act.activate = 1 ELSE 1=1 END')
			->andFilterWhere(['in', 'bod.id_estructura_arbol', explode(',', $ids_estructura_arbol)])
            ->andFilterWhere(['=', 'bod.id_empresa', Yii::$app->user->identity->id_empresa])
            // ->andFilterWhere(['=', 'bod_act.activate', 1])
            ->andFilterWhere(['=', 'bod.activate', 1])
            ->andFilterWhere(['like', 'act.codigo', $activo])
            // ->andFilterWhere(['=', "act.activate", 1])
            ->orderBy('bod_act.id_activo, bod_act.id_ubicacion')
			->limit($limit)
			->offset($offset)
			;
		$result = $query->all();
		// echo "<pre>";print_r($result); die;
		$array = [];
		if(!isset($result) && empty($result))
			return $array;

		$array_bodegas = [];$array_activos = [];$id_bodega = null;
		foreach ($result AS $key => $value) {
			$array_bodegas[$value['id_bodega']] = ['nombre' => $value['nombre_bodega'], 'cant_activos' => $value['cant_activos']];

			if($value['id_activo']){
				// $array_activos[$value['id_bodega']]['llantas'][$value['id_activo'].'-'.$value['ubicacion']] = $value['codigo'];

				// Consulta estado operatividad activo
				$select = "
					SELECT 
						detalle_transaccion.id_estado_control_activos
						, estado_control_activos.nombre AS estado_control_activos
						, estado_control_activos.color
					FROM contenido_transaccion
					INNER JOIN detalle_transaccion ON detalle_transaccion.id_detalle_transaccion = contenido_transaccion.id_detalle_transaccion
					LEFT JOIN estado_control_activos ON estado_control_activos.id_estado_control_activos = detalle_transaccion.id_estado_control_activos
					WHERE contenido_transaccion.activo_id = ".$value['id_activo']."
					AND contenido_transaccion.id_tipo_transaccion IN (0,5,6)
					ORDER BY contenido_transaccion.id_detalle_transaccion DESC
					LIMIT 1
				";
				$result = Yii::$app->db->createCommand($select)->queryOne();


				// Buscar en cambios de estado.
				$DetalleTransaccion = DetalleTransaccion::find()
					->select('condicion_operacion')
					->innerJoin('contenido_transaccion','contenido_transaccion.id_detalle_transaccion = detalle_transaccion.id_detalle_transaccion AND contenido_transaccion.activate = 1')
					->where('contenido_transaccion.activo_id=:activo_id ', [':activo_id' => $value['id_activo']])
					->orderBy('detalle_transaccion.id_detalle_transaccion DESC')
					->limit(1)
				->one();
				$value['condicion_operacion'] = $DetalleTransaccion->condicion_operacion?$DetalleTransaccion->condicion_operacion:$value['condicion_operacion'];


				$array_activos[$value['id_bodega']]['llantas'][$value['id_activo']] = [
					'posicion' => $value['ubicacion'],
					'codigo' => $value['codigo'],
					'icono' => $value['icono'],
					'activate' => $value['activate'],
					'id_estado_control_activos' => $result['id_estado_control_activos'],
					'estado_control_activos' => $result['estado_control_activos'],
					'condicion_operacion' => $value['condicion_operacion'],
				];
			}else{
				$array_activos[$value['id_bodega']]['llantas'] = [];
			}
			$id_bodega = $value['id_bodega'];
		}

		// Consulta estado operatividad activo
		$select = "
			SELECT
			--   bodega_activo.id_activo
			--   , bodega_activo.codigo,
			  estado_control_activos.id_estado_control_activos
			  , estado_control_activos.nombre AS estado_control_activos
			  , estado_control_activos.color
			  , count(bodega_activo.id_activo) AS cantidad
			FROM bodega_activo
			LEFT JOIN (
				SELECT * FROM (
				  SELECT
					detalle_transaccion.id_estado_control_activos
					, contenido_transaccion.activo_id
					, ROW_NUMBER() OVER (
						PARTITION BY contenido_transaccion.activo_id
						ORDER BY detalle_transaccion.id_detalle_transaccion DESC
					) AS consecutivo
				  FROM detalle_transaccion
				  INNER JOIN contenido_transaccion ON detalle_transaccion.id_detalle_transaccion = contenido_transaccion.id_detalle_transaccion AND contenido_transaccion.activate = 1
				  WHERE detalle_transaccion.id_estado_control_activos IS NOT NULL AND detalle_transaccion.activate = 1
				) AS estado 
				WHERE consecutivo = 1
			) AS estado ON estado.activo_id = bodega_activo.id_activo
			LEFT JOIN estado_control_activos ON estado_control_activos.id_estado_control_activos = estado.id_estado_control_activos
			WHERE bodega_activo.activate = 1 AND estado_control_activos.id_estado_control_activos IS NOT NULL
			AND bodega_activo.id_bodega = $id_bodega
			GROUP BY estado_control_activos.nombre, estado_control_activos.id_estado_control_activos, estado_control_activos.color
		";
		$result = Yii::$app->db->createCommand($select)->queryAll();
		// echo "<pre>result ";print_r($result);
		$resultado = [];
		foreach($result AS $values){
			$resultado[$values['id_estado_control_activos']] = [
				'estado_control_activos' => $values['estado_control_activos'],
				'color' => $values['color'],
				'cantidad' => $values['cantidad'],
			];
		}
		// echo "<pre>resultado ";print_r($resultado);

		foreach ($array_bodegas AS $key => $value) {
			$array[] = [
				'id' => $key,
				'text' => $value['nombre'],
				'cant_activos' => $value['cant_activos'],
				'array_suma_estado_activos' => $resultado,
				'llantas' => (isset($array_activos[$key]['llantas'])?$array_activos[$key]['llantas']:[]),
			];
		}
		return $array;
    }

    /*
	* Se busca bodega tendiendo como entrada la id_estructura_arbol que puede ser una ubicación
	* Este metodo se usa en la asignacion de activos a bodegas modulo control activos
    */
	public function buscarBodega($id_estructura_arbol){
		$veces = 1;$ubicacion = null;
		while($id_estructura_arbol){
			if(isset($id_estructura_arbol) && !empty($id_estructura_arbol)){
				$resp = $this->consultaBodega($id_estructura_arbol);
				$id_estructura_arbol = isset($resp['id_estructura_arbol'])?$resp['id_estructura_arbol']:null;
				if(isset($resp['data'])){
					return ['data' => $resp['data'], 'ubicacion' => $ubicacion];
				}
				if($veces == 1) $ubicacion = $resp['id_ubicacion'];
				$veces++;

			}
		}
	}

	private function consultaBodega($id_estructura_arbol){
	 	$array = [];
        $query = (new Query())
            ->select([
                'id_arbol' => 'est_arb.id_arbol',
                'id_estructura_arbol' => 'est_arb.estructura_arbol_padre_id',
                'id_bodega' => 'b.id_bodega',
                'nombre' => 'b.nombre',
                'ubicacion_bodega' => 'b.ubicacion_bodega',
                'es_eje' => 'b.es_eje',
                'cant_max_activos' => 'b.cant_max_activos',
            ])
            ->from('estructura_arbol AS est_arb')
            ->join('LEFT JOIN', 'bodega AS b', 'b.id_estructura_arbol = est_arb.id_estructura_arbol AND b.id_arbol = est_arb.id_arbol AND b.activate = 1 AND b.id_empresa = '.Yii::$app->user->identity->id_empresa)
            ->andFilterWhere(['=', 'est_arb.id_estructura_arbol', $id_estructura_arbol])
            ->andFilterWhere(['=', 'b.activate', 1]);

        if(!isset($query->all()[0])){
        	$array['data'] = [];
        }else{
	        $result = $query->all()[0];
	        // echo "-)".$result['id_bodega'].' -> '.$result['nombre']."\n";
	        if($result['ubicacion_bodega'] == 1){
	        	$array['id_estructura_arbol'] = $result['id_estructura_arbol'];
	        	$array['id_ubicacion'] = $result['id_bodega'];
	        }else{
	        	$array['data'] = $result;
	        }
	    }
        return $array;
	}

    /*
	* Dado el id del nodo se obtienen todos los hijos en todas las ramas
	* Este metodo se usa en la asignacion de activos a bodegas modulo control activos
	* Retorna array con ramas hijas y cadena con los ids de los nodo de dichas ramas 
    */
	public function hijosNodo($arbol = null, $id_estructura_arbol = null){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

    	if(!isset($arbol) && empty($arbol))
    		return false;

    	$campo_bod = '';$inner_bod = '';$campo_ubi = '';
    	if($arbol == 'BODEGA'){
    		$campo_bod = ", CASE WHEN bog.id_bodega IS NOT NULL AND bog.activate = 1 THEN 1 ELSE 0 END AS bodega_fisica";
			$campo_ubi = ", CASE WHEN ubicacion_bodega <> 1 AND (bog.id_bodega IS NOT NULL AND bog.activate = 1) THEN 0 ELSE 1 END AS ubicacion";
    		$inner_bod = 'LEFT JOIN bodega AS bog ON bog.id_estructura_arbol = est_arb.id_estructura_arbol AND bog.id_arbol = est_arb.id_arbol';
    	}

        // $select = "
            // SELECT 
				// est_arb.id_estructura_arbol AS id,
				// upper(est_arb.nombre) AS nombre,
				// est_arb.estructura_arbol_padre_id AS parent_id,
				// est_arb.icono AS icon,
				// est_arb.id_estructura_arbol_clon AS data_clonado,
				// CASE WHEN est_arb.id_estructura_arbol_clon IS NOT NULL THEN est_arb.id_estructura_arbol_clon
				// ELSE
				// (SELECT est_arb.id_estructura_arbol FROM estructura_arbol WHERE estructura_arbol.id_estructura_arbol_clon IN (est_arb.id_estructura_arbol) LIMIT 1)
				// END id_estructura_arbol_clon
				// $campo_bod
				// $campo_ubi
            // FROM estructura_arbol AS est_arb
            // INNER JOIN arbol AS arb ON arb.id_arbol = est_arb.id_arbol AND arb.activate = 1 AND arb.id_empresa = ".Yii::$app->user->identity->id_empresa." AND arb.tipo = '$arbol'
			// $inner_bod 
            // WHERE est_arb.activate = 1 -- AND est_arb.temporal = 1
            // ORDER BY est_arb.estructura_arbol_padre_id, est_arb.id_estructura_arbol
        // ";

		$temp = "
			set innodb_lock_wait_timeout=100;
			DROP TEMPORARY TABLE IF EXISTS temp_table_clones;
			CREATE TEMPORARY TABLE IF NOT EXISTS `temp_table_clones`  (
			  `id_estructura_arbol` integer(11) NULL,
			  `id_estructura_arbol_clon` integer(11) NULL,
			  INDEX `indice_temp_table_clones`(`id_estructura_arbol_clon`)
			);

			INSERT INTO temp_table_clones (id_estructura_arbol, id_estructura_arbol_clon)
			SELECT DISTINCT
				id_estructura_arbol, id_estructura_arbol_clon
			FROM estructura_arbol
			INNER JOIN arbol ON arbol.id_arbol = estructura_arbol.id_arbol AND arbol.activate = 1 
				AND id_empresa = ".Yii::$app->user->identity->id_empresa." AND tipo = '$arbol'
			WHERE estructura_arbol.activate = 1;
		";
		Yii::$app->db->createCommand($temp)->execute();

        $select = "
            SELECT 
				est_arb.id_estructura_arbol AS id,
				upper(est_arb.nombre) AS nombre,
				-- est_arb.estructura_arbol_padre_id AS parent_id,
				CASE WHEN '$arbol' = 'ACTIVO' THEN est_arb.id_estructura_activo ELSE est_arb.estructura_arbol_padre_id END AS parent_id,
				est_arb.icono AS icon,
				est_arb.id_estructura_arbol_clon AS data_clonado,
				CASE WHEN est_arb.id_estructura_arbol_clon IS NOT NULL THEN est_arb.id_estructura_arbol_clon
				ELSE
				(SELECT est_arb.id_estructura_arbol FROM temp_table_clones WHERE temp_table_clones.id_estructura_arbol_clon IN (est_arb.id_estructura_arbol) LIMIT 1)
				END id_estructura_arbol_clon
				$campo_bod
				$campo_ubi
            FROM estructura_arbol AS est_arb
            INNER JOIN arbol AS arb ON arb.id_arbol = est_arb.id_arbol AND arb.activate = 1 AND arb.id_empresa = ".(Yii::$app->user->identity->id_empresa?Yii::$app->user->identity->id_empresa:1)." AND arb.tipo = '$arbol'
            
			-- INNER JOIN parte ON parte.id_estructura_arbol = est_arb.id_estructura_arbol AND parte.activate = 1
			
			$inner_bod 
            WHERE est_arb.activate = 1 -- AND est_arb.temporal = 1
            ORDER BY est_arb.estructura_arbol_padre_id, est_arb.id_estructura_arbol
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
		$ramas = $this->buildTree($result, $id_estructura_arbol);

		$data = [
			'ids' => trim($this->nodos, ','),
			'ramas' => $ramas,
		];

        return $data;
    }

	/**
	* Se consulta taxonomia del nodo encontrado en la consulta de transacciones.
	**/
	public function taxonomiaNodo($id_estructura_arbol = null){
		ini_set('memory_limit','256M');
		ini_set('max_execution_time', 3600);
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
        $result = Yii::$app->db->createCommand($select)->queryAll();

		$this->lista_nodos_taxonomia = null;

		$this->buscarPadres($result, $id_estructura_arbol);

		// echo "<pre>";print_r($this->lista_nodos_taxonomia);die;
		return $this->lista_nodos_taxonomia;
    }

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

    /*
	* Dado el id del nodo y el array con la informacion de la consulta
	* Retorna los ramas hijas de nodo dado
	* Se obtiene una variable "$nodos" con la cadena de los ids de los nodos de las cadenas
    */
	public function buildTree(array $elements, $parentId = 0) {
		$branch = array();
		$this->nodos.= $parentId.',';
		foreach ($elements as $element) {
			if ($element['parent_id'] == $parentId) {
				$children = $this->buildTree($elements, $element['id']);
				if ($children) {
					$element['children'] = $children;
				}else{
					// Se obtiene los ultimo nodos de cada rama
					$this->array_hijos[] = $element;
				}

				$branch[] = $element;

				if (isset($element['es_eje']) && $element['es_eje'] == 1) {
					$element['icon'] = 'glyphicon glyphicon-record';
					$element['activos_hijos'] = $this->activosBodega($element['id']); // Se buscan las llantas que estan contenidos en el eje
					$this->array_ejes[] = $element;
				}
				// if($this->id_padre == $element['parent_id'] && (!isset($element['es_eje']) || $element['es_eje'] == 0)){
					// $this->array_hijos[] = $element;
				// }
			}
		}
		return $branch;
	}

    /*
	* Dado el id del nodo de la bodega activo se obtienen todos los hijos y los ejes
	* Este metodo se usa en la construccion del formulario movimiento de activos a bodegas
	* Retorna array con los hijos y otro con los ejes y llantas 
    */
	private $array_ejes;
	private $array_hijos;
	private $id_padre;
	public function EstructuraBodegasActivo($id_bodega = null){
		$this->id_padre = $id_bodega;
        $select = "
			SELECT
			    est_arb.id_estructura_arbol AS id,
			    upper(est_arb.nombre) AS text,
			    est_arb.icono AS icon,
			    CASE WHEN (select id_estructura_arbol from estructura_arbol where id_arbol = 1 and estructura_arbol_padre_id = 0) = est_arb.estructura_arbol_padre_id
			    THEN (select id_estructura_arbol from estructura_arbol where id_arbol = (SELECT id_arbol FROM arbol WHERE tipo = 'BODEGA') and estructura_arbol_padre_id = 0)
			    ELSE est_arb.estructura_arbol_padre_id END AS parent_id,
			    act.id_activo AS id_activo,
			    act.codigo,
				act.rotacion,
			    bod.id_bodega, 
			    bod.es_eje, 
			    bod.tipo_pacha,
				bod.agrupador,
			    bod.activate AS estado,
			    par.icono,
				estado_control_activos.id_estado_control_activos,
			    est_arb.activate,
				est_arb.orden
			FROM estructura_arbol AS est_arb
			INNER JOIN arbol AS arb ON arb.id_arbol = est_arb.id_arbol AND arb.activate = 1 AND arb.id_empresa = ".Yii::$app->user->identity->id_empresa."
			LEFT JOIN activo AS act ON act.id_estructura_arbol = est_arb.id_estructura_arbol -- AND act.activate = 1
			LEFT JOIN parte AS par ON par.id_parte = act.id_parte
			LEFT JOIN bodega AS bod ON bod.id_bodega = act.id_bodega AND bod.id_empresa = ".Yii::$app->user->identity->id_empresa."
			LEFT JOIN (
				SELECT
				  trans.activo_id 
				  , detalle_transaccion.id_estado_control_activos
				FROM (
				  SELECT activo_id, MAX(id_detalle_transaccion) AS id_detalle_transaccion FROM contenido_transaccion 
				  WHERE contenido_transaccion.id_tipo_transaccion IN (0,5,6)
				  GROUP BY activo_id
				) AS trans
				INNER JOIN detalle_transaccion ON detalle_transaccion.id_detalle_transaccion = trans.id_detalle_transaccion
			) AS estado_control_activos ON estado_control_activos.activo_id = act.id_activo
			WHERE est_arb.id_arbol = 1 -- AND est_arb.activate = 1
			ORDER BY est_arb.estructura_arbol_padre_id, est_arb.id_estructura_arbol, bod.agrupador
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();

		$ramas = $this->buildTree($result, $id_bodega);
		$data = [
			'hijos' => $this->array_hijos,
			'ejes' => $this->array_ejes,
		];

        return $data;
    }

    /*
	* Dados unos parametros de busqueda se consulta las transacciones realizadas entre bodegas
	* Este metodo se usa en el modulo de control de activos
	* Retorna array las información de las transacciones entre bodegas
    */
	public function ConsultaInspeccionesActivos($parametros){
		ini_set('memory_limit','256M');
		ini_set('max_execution_time', 3600);
		// echo "<pre>->";print_r($parametros); die;
		if(!$parametros){
			return [];
		}
		
		// Si tiene hijos el activo papá seleccionado
		$array = (new consultas)->hijosNodo('ACTIVO', Activo::findOne($parametros['aux_lista_activos'])->id_estructura_arbol);
// echo "<pre>";print_r($array['ramas']);
// echo "count = ".count($array['ramas']);
// die; 



		$fecha = '';$cond_activos_padre = '';$cond_activos_hijo = '';
		$fecha_transaccion ='';$cond_activos_padre_transaccion = '';$cond_activos_hijo_transaccion = '';$cond_activos_hijo_transaccion_tarea = '';
		if($parametros['aux_fecha_inicio']){
			$fecha = " AND cast(ins_act.fecha_creacion as date) = '".$parametros['aux_fecha_inicio']."'";
			$fecha_transaccion = " AND cast(bod_act.fecha_creacion as date) = '".$parametros['aux_fecha_inicio']."'";
		}

		if($parametros['aux_fecha_final']){
			$fecha = " AND cast(ins_act.fecha_creacion as date) = '".$parametros['aux_fecha_final']."'";
			$fecha_transaccion = " AND cast(bod_act.fecha_creacion as date) = '".$parametros['aux_fecha_final']."'";
		}

		if($parametros['aux_fecha_inicio'] && $parametros['aux_fecha_final']){
			$fecha = " AND (cast(ins_act.fecha_creacion as date) BETWEEN '".$parametros['aux_fecha_inicio']."' AND '".$parametros['aux_fecha_final']."')";
			$fecha_transaccion = " AND (cast(bod_act.fecha_creacion as date) BETWEEN '".$parametros['aux_fecha_inicio']."' AND '".$parametros['aux_fecha_final']."')";
		}

		if($parametros['aux_lista_activos']){
			if(!empty($parametros['aux_lista_activos_hijos'])){
				$cond_activos_padre = ' AND ins_act.id_activo_padre IN ('.$parametros['aux_lista_activos'].')';	
				$cond_activos_padre_transaccion = ' AND act_pad.id_activo IN ('.$parametros['aux_lista_activos'].')';
				$cond_activos_hijo_transaccion_tarea = ' AND tar.id_activo IN ('.$parametros['aux_lista_activos'].')';
			}else{
				$cond_activos_hijo_transaccion_tarea = ' AND tar.id_activo IN ('.$parametros['aux_lista_activos'].')';
				$count = count($array['ramas'] ?? []);
				if($count === 0){
					$cond_activos_padre = ' AND ins_act.id_activo IN ('.$parametros['aux_lista_activos'].')';		
					$cond_activos_padre_transaccion = ' AND bod_act.id_activo IN ('.$parametros['aux_lista_activos'].')';
				}else{
					$cond_activos_padre = ' AND (ins_act.id_activo_padre IN ('.$parametros['aux_lista_activos'].') OR ins_act.id_activo IN ('.$parametros['aux_lista_activos'].'))';		
					$cond_activos_padre_transaccion = ' AND act_pad.id_activo IN ('.$parametros['aux_lista_activos'].') OR bod_act.id_activo IN ('.$parametros['aux_lista_activos'].')';
				}
			}
		}else{
			$parametros['aux_lista_activos_hijos'] = null;
		}

		if($parametros['aux_lista_activos_hijos']){
			$cond_activos_hijo = ' AND ins_act.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
			$cond_activos_hijo_transaccion = ' AND bod_act.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
			$cond_activos_hijo_transaccion_tarea = ' AND tar.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
		}
		
		$iddb_tarea_montar = 1;

		$select = "
			-- CONSULTA TRANSACCIONES
/*
			SELECT
				tar.fecha_fin AS fecha_inspeccion
				, null AS nro_inspeccion
				, act_pad.id_activo AS id_activo_padre
				, act_pad.codigo AS codigo_activo_padre
				, act_pad.placa AS placa
				, cla_act.nombre AS clase_activo
				, mode.nombre AS modelo_activo
				, bod_act.id_activo AS id_activo_hijo
				, act.codigo AS codigo_activo_hijo
				, CONCAT(TRIM(acc.nombre),' ',CASE WHEN tar_teo.id_parte THEN TRIM(par.nombre) ELSE TRIM(compl.nombre) END) AS tarea
				-- , val_mon_cond_act.valor_uso_nuevo AS valor_nuevo
				-- , val_mon_cond_act.valor_uso_limite AS valor_limite
				-- , (
				-- 	SELECT 
				-- 		CASE WHEN valor_desgaste IS NOT NULL THEN valor_desgaste
				-- 		-- WHEN valor_desgaste IS NULL THEN NULL
				-- 		ELSE par_mar.valor_nuevo
				-- 		END 
				-- 	FROM valor_monitoreo_condicion_activo
				-- 	WHERE id_activo = bod_act.id_activo AND valor_monitoreo_condicion_activo.fecha_creacion <= bod_act.fecha_creacion
				-- 	ORDER BY fecha_creacion DESC
				-- 	LIMIT 1
				-- ) AS profundidad_marca_temporal
				
				
				
				,(
					SELECT parte_marca.valor_nuevo FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = act.id_activo and marca_activo.fecha_creacion <= bod_act.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion asc
					LIMIT 1
				) AS valor_nuevo
				,(
					SELECT parte_marca.valor_limite FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = act.id_activo and marca_activo.fecha_creacion <= bod_act.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion asc
					LIMIT 1
				) AS valor_limite
				, val_mon_cond_act.valor_uso_nuevo AS profundidad_marca_temporal
				
				
				, sis_med.nombre AS unidad_medida
				, val_mon_cond_act.valor_externo
				, val_mon_cond_act.valor_central
				, val_mon_cond_act.valor_interno
				, val_mon_cond_act.valor_desgaste AS valor_bajo
				, round((val_mon_cond_act.valor_externo+val_mon_cond_act.valor_central+val_mon_cond_act.valor_interno)/3, 1) AS valor_promedio
				, ABS(val_mon_cond_act.valor_externo - val_mon_cond_act.valor_interno) AS diferencia_lados
				, var_con.nombre AS variable_control
				, tar.valor_var_actual AS valor_variable_control_actual
				, val_mon_cond_act.presion_inflado AS valor_encontrado
				, (
					SELECT DISTINCT
					  CAST(tarea.fecha_inicio AS date) AS fecha_inicio
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					INNER JOIN activo ON tarea.id_activo = activo.id_activo
					INNER JOIN (
					  SELECT id_activo, id_parte_marca, id_calidad_repuesto, min(fecha_creacion) AS fecha_creacion
					  FROM marca_activo
					  GROUP BY 1,2,3
					) AS marca_activo ON marca_activo.id_parte_marca = activo.id_parte_marca 
					  AND marca_activo.id_activo = tarea.id_activo
					  AND tarea.fecha_creacion >= marca_activo.fecha_creacion
					WHERE tarea.id_activo = bod_act.id_activo
					LIMIT 1
				) AS fecha_montaje	
				, (
					SELECT DISTINCT
					  tarea.valor_var_actual
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					INNER JOIN activo ON tarea.id_activo = activo.id_activo
					INNER JOIN (
					  SELECT id_activo, id_parte_marca, id_calidad_repuesto, min(fecha_creacion) AS fecha_creacion
					  FROM marca_activo
					  GROUP BY 1,2,3
					) AS marca_activo ON marca_activo.id_parte_marca = activo.id_parte_marca 
					  AND marca_activo.id_activo = tarea.id_activo
					  AND tarea.fecha_creacion >= marca_activo.fecha_creacion
					WHERE tarea.id_activo = bod_act.id_activo
					LIMIT 1
				) AS valor_variable_montaje
				, (
						SELECT valor_desgaste FROM valor_monitoreo_condicion_activo
						WHERE id_activo = bod_act.id_activo AND id_tarea = tar.id_tarea
						ORDER BY fecha_creacion DESC
						LIMIT 1
				) AS mm_restantes_de_llanta
	
				, act.valor_actual
				, 'transacción' AS fuente
				, bod_act.fecha_creacion
			FROM bodega_activo AS bod_act
			LEFT JOIN valor_monitoreo_condicion_activo AS val_mon_cond_act ON bod_act.id_activo = val_mon_cond_act.id_activo
				-- AND CAST(bod_act.fecha_creacion AS date) = CAST(val_mon_cond_act.fecha_creacion AS date)
				AND val_mon_cond_act.activate = 1
			INNER JOIN bodega AS bod ON bod.id_bodega = bod_act.id_bodega
			LEFT JOIN activo AS act_pad ON act_pad.id_estructura_arbol = (select buscar_activo_mayor(bod.id_estructura_arbol))
			LEFT JOIN parte_marca AS par_mar ON par_mar.id_parte_marca = act_pad.id_parte_marca
			LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar.id_clase_activo
			LEFT JOIN modelo AS mode ON mode.id_modelo = par_mar.id_modelo
			LEFT JOIN activo AS act ON act.id_activo = bod_act.id_activo
			LEFT JOIN sistema_medida AS sis_med ON sis_med.id_sistema_medida = val_mon_cond_act.id_sistema_medida
			INNER JOIN tarea AS tar ON bod_act.id_tarea = tar.id_tarea
			INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
			INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica
			INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion
			LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
			LEFT JOIN complemento AS compl ON compl.id_complemento = tar_teo.id_complemento
			INNER JOIN variable_control AS var_con ON var_con.id_variable_control = tar.id_variable_control
			WHERE bod_act.activate IN (1) $fecha_transaccion $cond_activos_padre_transaccion $cond_activos_hijo_transaccion
*/
			SELECT
			  fecha_inspeccion
			  , null AS nro_inspeccion
				, act_pad.id_activo AS id_activo_padre
				, act_pad.codigo AS codigo_activo_padre
				, act_pad.placa AS placa
				, cla_act.nombre AS clase_activo
				, mode.nombre AS modelo_activo
				, bod_act.id_activo AS id_activo_hijo
				, act.codigo AS codigo_activo_hijo
			  , tarea
				,(
					SELECT parte_marca.valor_nuevo FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = act.id_activo and marca_activo.fecha_creacion <= bod_act.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion asc
					LIMIT 1
				) AS valor_nuevo
				,(
					SELECT parte_marca.valor_limite FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = act.id_activo and marca_activo.fecha_creacion <= bod_act.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion asc
					LIMIT 1
				) AS valor_limite
				, val_mon_cond_act.valor_uso_nuevo AS profundidad_marca_temporal
				, sis_med.nombre AS unidad_medida
				, val_mon_cond_act.valor_externo
				, val_mon_cond_act.valor_central
				, val_mon_cond_act.valor_interno
				, val_mon_cond_act.valor_desgaste AS valor_bajo
				, round((val_mon_cond_act.valor_externo+val_mon_cond_act.valor_central+val_mon_cond_act.valor_interno)/3, 1) AS valor_promedio
			  , ABS(val_mon_cond_act.valor_externo - val_mon_cond_act.valor_interno) AS diferencia_lados
			  , variable_control
			  , valor_variable_control_actual
			  , val_mon_cond_act.presion_inflado AS valor_encontrado
				, (
					SELECT DISTINCT
					  CAST(tarea.fecha_inicio AS date) AS fecha_inicio
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					INNER JOIN activo ON tarea.id_activo = activo.id_activo
					INNER JOIN (
					  SELECT id_activo, id_parte_marca, id_calidad_repuesto, min(fecha_creacion) AS fecha_creacion
					  FROM marca_activo
					  GROUP BY 1,2,3
					) AS marca_activo ON marca_activo.id_parte_marca = activo.id_parte_marca 
					  AND marca_activo.id_activo = tarea.id_activo
					  AND tarea.fecha_creacion >= marca_activo.fecha_creacion
					WHERE tarea.id_activo = bod_act.id_activo
					LIMIT 1
				) AS fecha_montaje
				, (
					SELECT DISTINCT
					  tarea.valor_var_actual
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					INNER JOIN activo ON tarea.id_activo = activo.id_activo
					INNER JOIN (
					  SELECT id_activo, id_parte_marca, id_calidad_repuesto, min(fecha_creacion) AS fecha_creacion
					  FROM marca_activo
					  GROUP BY 1,2,3
					) AS marca_activo ON marca_activo.id_parte_marca = activo.id_parte_marca 
					  AND marca_activo.id_activo = tarea.id_activo
					  AND tarea.fecha_creacion >= marca_activo.fecha_creacion
					WHERE tarea.id_activo = bod_act.id_activo
					LIMIT 1
				) AS valor_variable_montaje
				, (
						SELECT valor_desgaste FROM valor_monitoreo_condicion_activo
						WHERE id_activo = bod_act.id_activo AND id_tarea = ultimo_montaje.id_tarea
						ORDER BY fecha_creacion DESC
						LIMIT 1
				) AS mm_restantes_de_llanta
				, act.valor_actual
				, 'transacción' AS fuente
				, bod_act.fecha_creacion
			FROM (
				SELECT
					tar.id_tarea
					, tar.fecha_fin AS fecha_inspeccion
					, CONCAT(TRIM(acc.nombre),' ',CASE WHEN tar_teo.id_parte THEN TRIM(par.nombre) ELSE TRIM(compl.nombre) END) AS tarea			
					, tar.valor_var_actual AS valor_variable_control_actual
					, var_con.nombre AS variable_control
				FROM tarea AS tar
				INNER JOIN tarea_estado AS tar_est ON tar.id_tarea = tar_est.id_tarea 
					AND tar_est.activate = 1 AND tar_est.id_estado = ".Yii::$app->params['estado_cierre']." 
				INNER JOIN tarea_politica AS tar_pol ON tar.id_tarea_politica = tar_pol.id_tarea_politica
				INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica
				INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion AND acc.id_accion = $iddb_tarea_montar
				LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
				LEFT JOIN complemento AS compl ON compl.id_complemento = tar_teo.id_complemento
				INNER JOIN variable_control AS var_con ON var_con.id_variable_control = tar.id_variable_control
				WHERE tar.activate IN (1) $cond_activos_hijo_transaccion_tarea
				ORDER BY tar.fecha_inicio DESC
				LIMIT 1
			) AS ultimo_montaje
			INNER JOIN bodega_activo AS bod_act ON bod_act.id_tarea = ultimo_montaje.id_tarea 
			$cond_activos_hijo_transaccion $fecha_transaccion
			LEFT JOIN valor_monitoreo_condicion_activo AS val_mon_cond_act ON bod_act.id_activo = val_mon_cond_act.id_activo
				-- AND CAST(bod_act.fecha_creacion AS date) = CAST(val_mon_cond_act.fecha_creacion AS date)
				AND val_mon_cond_act.activate = 1
			INNER JOIN bodega AS bod ON bod.id_bodega = bod_act.id_bodega
			LEFT JOIN activo AS act_pad ON act_pad.id_estructura_arbol = (select buscar_activo_mayor(bod.id_estructura_arbol)) 
			LEFT JOIN parte_marca AS par_mar ON par_mar.id_parte_marca = act_pad.id_parte_marca
			LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar.id_clase_activo
			LEFT JOIN modelo AS mode ON mode.id_modelo = par_mar.id_modelo
			LEFT JOIN activo AS act ON act.id_activo = bod_act.id_activo
			LEFT JOIN sistema_medida AS sis_med ON sis_med.id_sistema_medida = val_mon_cond_act.id_sistema_medida
			WHERE 1 = 1 $cond_activos_padre_transaccion 

			UNION

			-- CONSULTA INSPECCIONES
			SELECT
				ins_act.fecha_inspeccion, 
				ins_act.nro_inspeccion, 
				ins_act.id_activo_padre, 
				act_padre.codigo AS codigo_activo_padre, 
				act_padre.placa,
				cla_act.nombre AS clase_activo,
				mode.nombre AS modelo_activo,
				ins_act.id_activo AS id_activo_hijo,
				act.codigo AS codigo_activo_hijo,
				null AS tarea,
				par_mar.valor_nuevo,
				par_mar.valor_limite,
				(
					SELECT 
						CASE WHEN valor_desgaste IS NOT NULL THEN valor_desgaste
						-- WHEN valor_desgaste IS NULL THEN NULL
						ELSE par_mar.valor_nuevo
						END 
					FROM valor_monitoreo_condicion_activo
					WHERE id_activo = ins_act.id_activo AND valor_monitoreo_condicion_activo.fecha_creacion <= ins_act.fecha_creacion
					ORDER BY fecha_creacion DESC
					LIMIT 1
				) AS profundidad_marca_temporal,
				sis_med.nombre AS unidad_medida, 
				ins_act.valor_externo, 
				ins_act.valor_central, 
				ins_act.valor_interno,
				CASE
					WHEN ins_act.valor_externo <= ins_act.valor_central AND ins_act.valor_externo <= ins_act.valor_interno THEN ins_act.valor_externo
					WHEN ins_act.valor_central <= ins_act.valor_externo AND ins_act.valor_central <= ins_act.valor_interno THEN ins_act.valor_central
					WHEN ins_act.valor_interno <= ins_act.valor_externo AND ins_act.valor_interno <= ins_act.valor_central THEN ins_act.valor_interno
					ELSE ins_act.valor_central
				END AS valor_bajo,
				round((ins_act.valor_externo+ins_act.valor_central+ins_act.valor_interno)/3, 1) AS valor_promedio,
				ABS(ins_act.valor_externo - ins_act.valor_interno) AS diferencia_lados,
				var_con.nombre AS variable_control, 
				ins_act.valor_variable_control_actual,
				ins_act.valor_encontrado,
				(
					SELECT MAX(tarea.fecha_fin) from tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					WHERE tarea.id_activo = ins_act.id_activo AND tarea.fecha_fin <= ins_act.fecha_inspeccion
				) AS fecha_montaje,
				(
					SELECT MAX(tarea.valor_var_actual) 
					FROM tarea
					INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.id_estado = 7
					INNER JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
					INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
					AND tarea_teorica.id_accion = 1 
					WHERE tarea.id_activo = ins_act.id_activo AND tarea.fecha_fin <= ins_act.fecha_inspeccion
				) AS valor_variable_montaje,
				null AS mm_restantes_de_llanta,
				act_padre.valor_actual
				, 'inspección' AS fuente
				, ins_act.fecha_creacion
			FROM inspeccion_activo AS ins_act
			INNER JOIN variable_control AS var_con ON var_con.id_variable_control = ins_act.id_variable_control
			INNER JOIN activo AS act_padre ON act_padre.id_activo = ins_act.id_activo_padre
			LEFT JOIN parte_marca AS par_mar_padre ON par_mar_padre.id_parte_marca = act_padre.id_parte_marca
			LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar_padre.id_clase_activo
			LEFT JOIN modelo AS mode ON mode.id_modelo = par_mar_padre.id_modelo
			INNER JOIN activo AS act ON act.id_activo = ins_act.id_activo
			INNER JOIN parte_marca AS par_mar ON par_mar.id_parte_marca = act.id_parte_marca
			INNER JOIN sistema_medida AS sis_med ON sis_med.id_sistema_medida = par_mar.unidad_medida_id
			-- LEFT JOIN alistamiento AS ali ON ali.id_inspeccion_activo = ins_act.id_inspeccion_activo AND ali.activate = 1
			WHERE ins_act.activate = 1 $fecha $cond_activos_padre $cond_activos_hijo 
			-- Filtrar las ultima inspecciones
			AND ins_act.id_inspeccion_activo IN (
				SELECT 
					id_inspeccion_activo
				FROM (
				  SELECT
					ins_act.id_inspeccion_activo
				--     , ins_act.id_activo_padre
				--     , ins_act.id_activo
				--     , ins_act.fecha_inspeccion
				--     , ins_act.fecha_creacion
					, @rn := IF(CONCAT(ins_act.id_activo_padre,'',ins_act.id_activo) = @prev_menu_cat,@rn+1,1) AS consecutivo
					, @prev_menu_cat := CONCAT(ins_act.id_activo_padre,'',ins_act.id_activo) AS menu_cat
				  FROM (SELECT @prev_menu_cat := NULL, @rn := 0) i
				  CROSS
					 JOIN inspeccion_activo AS ins_act ON ins_act.activate = 1
				  ORDER BY 
					ins_act.id_activo_padre
					, ins_act.id_activo
					, ins_act.fecha_inspeccion DESC
					, ins_act.fecha_creacion DESC
				) AS ultimas_inspecciones
				WHERE consecutivo = 1
			)

			ORDER BY 
				fecha_inspeccion DESC
				, codigo_activo_padre ASC
			LIMIT 1
		";
		// echo "<pre>->";print_r($select); die;
		$result = Yii::$app->db->createCommand($select)->queryAll();
		$array_data = [];
		foreach($result AS $key => $data){
			$array_data[$key]['fecha_inspeccion'] = date_format(date_create($data['fecha_inspeccion']), 'Y-m-d');
			$array_data[$key]['nro_inspeccion'] = $data['nro_inspeccion'];
			$array_data[$key]['código_activo'] = $data['codigo_activo_padre'];
			$array_data[$key]['clase_activo'] = $data['clase_activo'];
			$array_data[$key]['modelo_activo'] = $data['modelo_activo'];
			$array_data[$key]['placa'] = $data['placa'];

			$info_activo = $this->informacionactivoinspeccion($data['id_activo_hijo']);
			$array_data[$key]['id_activo_hijo'] = $data['id_activo_hijo'];
			$array_data[$key]['código_activo_hijo'] = $data['codigo_activo_hijo'];
			$array_data[$key]['tarea'] = $data['tarea'];
			$array_data[$key]['marca_nueva'] = $info_activo[0]['marca_nueva'];
			$array_data[$key]['marca_temporal'] = $info_activo[0]['marca_temporal'];
			$array_data[$key]['clase_activo_hijo'] = $info_activo[0]['clase_parte'];
			$array_data[$key]['modelo_activo_hijo'] = $info_activo[0]['modelo'];
			$array_data[$key]['tipo_eje'] = $info_activo[0]['tipo_eje'];
			$array_data[$key]['calidad_repuesto'] = $info_activo[0]['calidad_repuesto'];
			$array_data[$key]['posicion_absoluta'] = $info_activo[0]['posicion_absoluta'];
			$array_data[$key]['Valor_variable_control_uso_nuevo_activo_hijo'] = $data['valor_nuevo'];
			$array_data[$key]['Valor_variable_control_uso_mínima_activo_hijo'] = $data['valor_limite'];
			$array_data[$key]['profundidad_marca_temporal_nueva'] = $data['profundidad_marca_temporal']?$data['profundidad_marca_temporal']: $data['valor_nuevo'];
			$array_data[$key]['ultima_profundidad'] = $info_activo[0]['ultima_profundidad'];
			$array_data[$key]['profundidad_exterior'] = $data['valor_externo'];
			$array_data[$key]['profundidad_central'] = $data['valor_central'];
			$array_data[$key]['profundidad_interior'] = $data['valor_interno'];
			$array_data[$key]['profundidad_baja'] = $data['valor_bajo'];
			$array_data[$key]['profundidad_promedio'] = $data['valor_promedio'];
			$array_data[$key]['diferencia_lados'] = $data['diferencia_lados'];
			// $array_data[$key]['mm_desgaste'] = $data['valor_nuevo']-($array_data[$key]['ultima_profundidad'] - $array_data[$key]['mm_desgaste']);
			$array_data[$key]['mm_desgaste'] = $array_data[$key]['profundidad_marca_temporal_nueva'] - $data['valor_bajo'];
			$array_data[$key]['mm_remanente'] = $data['mm_restantes_de_llanta'];

			// $rodado = ($array_data[$key]['ultima_profundidad'] - $array_data[$key]['profundidad_baja']) <= 0 ? '' : (1 - ($array_data[$key]['mm_remanente'] - 2) / $array_data[$key]['ultima_profundidad']) * 100;

			if($data['mm_restantes_de_llanta'] == $data['valor_nuevo'])
				$rodado = 0;
			else
				$rodado = (1-(($data['mm_restantes_de_llanta']*1/($array_data[$key]['profundidad_marca_temporal_nueva']-$data['valor_limite']))-($data['valor_limite']*1/($array_data[$key]['profundidad_marca_temporal_nueva']-$data['valor_limite']))))*100;

			$array_data[$key]['%_desgaste'] = $rodado?number_format($rodado, 1):'';

			if ($rodado == "") {
				$valor = "Error-revisar datos";
			} elseif ($rodado > 99) {
				$valor = "Vida consumida del 100%";
			} elseif ($rodado > 90) {
				$valor = "Vida consumida del 90% - 99%";
			} elseif ($rodado > 71) {
				$valor = "Vida consumida del 71% - 89%";
			} elseif ($rodado > 50) {
				$valor = "Vida consumida del 50% - 70%";
			} elseif ($rodado > 0) {
				$valor = "Vida consumida del 0% - 50%";
			}

			$array_data[$key]['referencia_desgaste'] = $valor;

			if($data['fecha_montaje'])
				$array_data[$key]['fecha_montaje'] =  $data['fecha_montaje'];
			else
				$array_data[$key]['fecha_montaje'] = $array_data[$key - 1]['fecha_montaje'];

			if($data['valor_variable_montaje'])
				$array_data[$key]['km_montaje'] =  $data['valor_variable_montaje'];
			else
				$array_data[$key]['km_montaje'] = $array_data[$key - 1]['km_montaje'];

			// Si no ya fecha de montaje
			if(!$array_data[$key]['fecha_montaje']){
				$array_data[$key]['fecha_montaje'] = '0000-00-00';
			}

			$km_actual = $data['valor_variable_control_actual'];
			$array_data[$key]['km_actual'] = number_format($km_actual, 0);
			$km_recorrido = $km_actual - $array_data[$key]['km_montaje'];
			$array_data[$key]['km_recorrido'] = number_format($km_recorrido, 0);
			$km_mm = ($km_recorrido == 0 || $array_data[$key]['mm_desgaste'] == 0)?0:($km_recorrido / $array_data[$key]['mm_desgaste']);
			$array_data[$key]['km/mm'] = number_format($km_mm, 0);

			// $proyeccion_segun_var_control = ($km_mm == '')?0:($km_mm*($array_data[$key]['ultima_profundidad']-$array_data[$key]['profundidad_baja']));

			// $array_data[$key]['proyeccion_segun_var_control'] = number_format($proyeccion_segun_var_control, 0);

			$valor_actual = $data['valor_actual'];
			$array_data[$key]['costo_llanta_nueva/reencauche'] = number_format($valor_actual, 0);
			
			$km_remanente = ($data['valor_bajo'] < 2)?0:($data['valor_bajo']-2)*$km_mm;
			
			if($km_remanente <> 0)
				$array_data[$key]['cpk'] = number_format(round($valor_actual / $km_remanente,2), 2);
			else
				$array_data[$key]['cpk'] = 0;

			$array_data[$key]['presion_recomendada'] = $info_activo[0]['presion_recomendada'];
			$array_data[$key]['presion_encontrada'] = $data['valor_encontrado'];

			if($array_data[$key]['presion_encontrada'])
				$array_data[$key]['diferencia_presion'] = $array_data[$key]['presion_encontrada'] - $array_data[$key]['presion_recomendada'];
			else
				$array_data[$key]['diferencia_presion'] = 0;

			if($array_data[$key]['presion_recomendada']){
				$array_data[$key]['%_perdida'] = ROUND(($array_data[$key]['presion_recomendada'] <> '')?($array_data[$key]['diferencia_presion']/$array_data[$key]['presion_recomendada'])*100:'', 2);
				// $array_data[$key]['%_perdida'] = ($array_data[$key]['diferencia_presion']/$array_data[$key]['presion_recomendada'])*100;
			}else{
				$array_data[$key]['%_perdida'] = 0;
			}

			if ($array_data[$key]['%_perdida'] === "") {
				$valor = "";
			} elseif ($array_data[$key]['%_perdida']<=7 && $array_data[$key]['%_perdida']>=-7) {
				$valor = "Presión correcta";
			} elseif ($array_data[$key]['%_perdida']>=-12 && $array_data[$key]['%_perdida']<=-7) {
				$valor = "Baja presión";
			} elseif ($array_data[$key]['%_perdida']<=-12) {
				$valor = "Muy baja presión";
			} elseif ($array_data[$key]['%_perdida']>=7 && $array_data[$key]['%_perdida']<=12) {
				$valor = "Alta presión";
			} elseif ($array_data[$key]['%_perdida']>12) {
				$valor = "Muy alta presión";
			}

			$array_data[$key]['referencia_perdida'] = $valor;

			$interval = date_diff(date_create($array_data[$key]['fecha_montaje']), date_create($array_data[$key]['fecha_inspeccion']));
			$meses_trabajo = $interval->format('%R%a') / 30;
			$array_data[$key]['meses_trabajo'] = number_format($meses_trabajo, 1);

			$array_data[$key]['km_remanente'] = number_format($km_remanente, 1);
			if($km_recorrido > 0 && $interval->format('%R%a') > 0){
				// Yii::error("array_data: " . $interval->format('%R%a') . print_r($array_data, true), "error", "application.model.Consultas");
				$dias_aprox_desmontaje = ($data['fecha_inspeccion'] !== '' && $array_data[$key]['fecha_montaje'] !== '')?($km_remanente/($km_recorrido/($interval->format('%R%a')))):'';
			}else{
				$dias_aprox_desmontaje = 0;
			}

			$array_data[$key]['dias_aprox_desmontaje'] = number_format($dias_aprox_desmontaje,0);

			$array_data[$key]['fecha_aprox_desmontaje'] = date('Y-m-d', strtotime ( "+".floor($dias_aprox_desmontaje)." days" , strtotime ($data['fecha_inspeccion'])));

			$array_data[$key]['km_aprox_desmontaje'] = number_format($km_remanente + $km_actual,0);

			$array_data[$key]['fuente'] = $data['fuente'];
		}
		// echo "<pre>array_data = ";print_r($array_data);die;

		$URL = $_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_inspecciones_control_activos.php';
		$curl = curl_init();
		curl_setopt_array($curl, array(
				CURLOPT_URL => $URL,
				// CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				// CURLOPT_NOBODY => true,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => array('array_data' => json_encode($array_data))
			)
		);

		$headers = explode("\n", curl_exec($curl));
		// echo "<pre>";print_r($headers);die;
		curl_close($curl);

		return $array_data;
	}

    /*
	* Dados unos parametros de busqueda se consulta las transacciones realizadas entre bodegas
	* Este metodo se usa en el modulo de control de activos
	* Retorna array las información de las transacciones entre bodegas
    */
	public function ConsultaTransaccionesBodegas($parametros){
		ini_set('memory_limit','256M');
		ini_set('max_execution_time', 3600);
		// echo "<pre>->";print_r($parametros); die;
		if(!$parametros){
			return [];
		}		

		$cond_activos_hijo = '';

		// $id_accion = 9;
		$criterio_calculo = CriterioCalculo::findOne(['id_criterio_calculo' => $parametros['aux_criterio_calculo']]);
		if($criterio_calculo){
			// echo "<pre>id_accion1 = ";print_r($criterio_calculo->id_accion1);
			// echo "<pre>id_accion2 = ";print_r($criterio_calculo->id_accion2);
			$id_accion = $criterio_calculo->id_accion2;
			$id_accion1 = $criterio_calculo->id_accion1;
		}

		$tarea_calculo = TareaTeorica::find()
			->select('tarea_teorica.id_tarea_teorica')
			->innerJoin('tarea_politica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
			->innerJoin('tarea', 'tarea.id_tarea_politica = tarea_politica.id_tarea_politica')
			->innerJoin('bodega_activo', 'bodega_activo.id_activo = tarea.id_activo')
			->andWhere(['bodega_activo.id_activo' => $parametros['aux_lista_activos']])
			->andWhere(['id_accion' => $id_accion])
			->groupBy('tarea_teorica.id_tarea_teorica')
		->All();
		$array_tarea_calculo = [];
		foreach($tarea_calculo AS $datacalculo){
			$array_tarea_calculo[] = $datacalculo->id_tarea_teorica;
		}

		// $count = count($array_tarea_calculo ?? []);
		// if($count == 0){
			// return [];
		// }		
		// echo "<pre>->";print_r($array_tarea_calculo);die;

		$fecha = '';$fecha_inspeccion = '';$fecha_inspeccion_inspecciones = '';
		if($parametros['aux_fecha_inicio']){
			$fecha = "cast(bodega_activo.fecha_creacion as date) = '".$parametros['aux_fecha_inicio']."'";
			$$fecha_inspeccion = "cast(val_mon_cond_act.fecha_creacion as date) = '".$parametros['aux_fecha_inicio']."'";
			$$fecha_inspeccion_inspecciones = "cast(ins_act.fecha_creacion as date) = '".$parametros['aux_fecha_inicio']."'";
		}

		if($parametros['aux_fecha_final']){
			$fecha = "cast(bodega_activo.fecha_creacion as date) = '".$parametros['aux_fecha_final']."'";
			$fecha_inspeccion = "cast(tar.fecha_creacion as date) = '".$parametros['aux_fecha_final']."'";
		}

		if($parametros['aux_fecha_inicio'] && $parametros['aux_fecha_final']){
			$fecha = "(cast(bodega_activo.fecha_creacion as date) BETWEEN '".$parametros['aux_fecha_inicio']."' AND '".$parametros['aux_fecha_final']."')";
			$fecha_inspeccion = "(cast(tar.fecha_creacion as date) BETWEEN '".$parametros['aux_fecha_inicio']."' AND '".$parametros['aux_fecha_final']."')";
			$fecha_inspeccion_inspecciones = "(cast(ins_act.fecha_creacion as date) BETWEEN '".$parametros['aux_fecha_inicio']."' AND '".$parametros['aux_fecha_final']."')";
		}
		if($parametros['aux_lista_activos']){
			if(!empty($parametros['aux_lista_activos_hijos'])){
				$cond_activos = ' AND bodega_activo.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
				$cond_activos_inspecciones = ' AND activo.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
				$cond_activos_inspecciones_inspecciones = ' AND ins_act.id_activo IN ('.$parametros['aux_lista_activos_hijos'].')';
			}else{
				$array = [];
				$array = (new consultas)->hijosNodo('ACTIVO', Activo::findOne($parametros['aux_lista_activos'])->id_estructura_arbol);

				$activos = Activo::find()
					->select('id_activo')
					->where(['IN', 'id_estructura_arbol', explode(',',$array['ids'])])
					// ->andWhere(['IN', 'id_activo', $parametros['aux_lista_activos_hijos']])
					->asArray()
				->all();
			
				$lista_activos = '';
				foreach($activos AS $data){
					$lista_activos.= $data['id_activo'].',';
				}

				$cond_activos = ' AND bodega_activo.id_activo IN ('.TRIM($lista_activos,',').')';
				$cond_activos_inspecciones = ' AND activo.id_activo IN ('.TRIM($lista_activos,',').')';
				$cond_activos_inspecciones_inspecciones = ' AND ins_act.id_activo IN ('.TRIM($lista_activos,',').')';
			}
		}

		$cond_bodegas = '';
		if($parametros['aux_lista_bodegas']){
			$cond_bodegas = 'AND bodega.id_bodega IN ('.$parametros['aux_lista_bodegas'].')';
		}

		// Consulta transacciones
        $select = "
			SELECT DISTINCT
				mov.*
				,(
					SELECT 
						CASE WHEN valor_desgaste IS NOT NULL THEN valor_desgaste
						-- WHEN valor_desgaste IS NULL THEN NULL
						ELSE mov.valor_nuevo
						END 
					FROM valor_monitoreo_condicion_activo
					WHERE id_activo = mov.id_activo AND id_tarea = mov.nro_tarea 
					ORDER BY fecha_creacion DESC
					LIMIT 1
				) AS valor_de_variable_de_control_nueva_en_el_montaje
				,(
					SELECT presion_inflado FROM valor_monitoreo_condicion_activo
					WHERE id_activo = mov.id_activo AND id_tarea = mov.nro_tarea 
					ORDER BY fecha_creacion DESC
					LIMIT 1
				) AS presion_actual
				,(
					SELECT marca.nombre FROM marca_activo 
					INNER JOIN marca ON marca.id_marca = marca_activo.id_marca
					WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc 
					LIMIT 1
				) as marca_remanofactura
				,(
					SELECT calidad_repuesto.nombre FROM marca_activo 
					INNER JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = marca_activo.id_calidad_repuesto
					WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc 
					LIMIT 1
				) as calidad_repuesto
				,(
					SELECT clase_activo.nombre FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN clase_activo ON clase_activo.id_clase_activo = parte_marca.id_clase_activo
					WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc 
					LIMIT 1
				) as clase_parte
				,(
					SELECT modelo.nombre FROM marca_activo 
					INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc 
					LIMIT 1
				) as modelo
				, mov.Valor_variable_de_control_nueva_del_activo
				,(
					-- SELECT parte_marca.valor_limite FROM marca_activo 
					-- INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					-- INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					-- WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					-- ORDER BY marca_activo.fecha_creacion desc 
					-- LIMIT 1
					SELECT parte_marca.valor_limite FROM parte_marca
					LEFT JOIN marca_activo ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
					LEFT JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
					WHERE id_activo = mov.id_activo -- and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc
					LIMIT 1
				) as variable_de_control_mínima_del_activo
				,(
					SELECT valor_activo FROM marca_activo 
					WHERE id_activo = mov.id_activo and marca_activo.fecha_creacion <= mov.fecha_creacion 
					ORDER BY marca_activo.fecha_creacion desc
					LIMIT 1
				) as Valor_de_activo_remanofacturado
				/*
				,(
					CASE WHEN mov.mm_restantes_de_llanta = mov.Valor_variable_de_control_nueva_del_activo THEN 100
					  ELSE
					  (1-((mov.mm_restantes_de_llanta*1/(mov.Valor_variable_de_control_nueva_del_activo-mov.valor_limite))-(mov.valor_limite*1/(mov.Valor_variable_de_control_nueva_del_activo-mov.valor_limite))))*100
					END
				) AS porcentaje_consumo
				*/
				,null AS porcentaje_consumo
			FROM (
				SELECT DISTINCT
					activo.id_activo,
					UPPER(activo.nombre) AS activo,
					(
						SELECT
						CONCAT(bodega.id_bodega,' - ',bodega.nombre) AS bodega
						FROM bodega_activo AS bod_act
						INNER JOIN bodega ON bodega.id_bodega = bod_act.id_bodega
						WHERE bod_act.id_activo = bodega_activo.id_activo AND bod_act.fecha_creacion < bodega_activo.fecha_creacion
						ORDER BY bod_act.fecha_creacion DESC 
						LIMIT 1
					) AS bodega_origen,
					bodega.id_bodega,
					UPPER(bodega.nombre) AS bodega_destino,
					bodega_activo.id_ubicacion AS posicion_en_eje,
					bodega_activo.posicion_absoluta AS posicion_absoluta,
					bodega_activo.taxonomia,
					bodega_activo.fecha_creacion,
					detalle_transaccion.fecha_transaccion,
					tarea.fecha_inicio AS fecha_inicio_tarea,
					tarea.fecha_fin AS fecha_fin_tarea,
					cal_rep_orig.marca AS marca_nueva,
					parte_marca.valor_nuevo,
					parte_marca.valor_limite,
					activo.valor_compra AS Valor_de_activo_nuevo,
					tarea.valor_var_actual AS kilometraje,
					UPPER(concat(empleado.nombre, '', empleado.apellido)) AS Nombre_del_tecnico,
					UPPER(oficio.nombre) AS oficio,
					tarea_teorica.id_tarea_teorica,
					CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN parte_tar_teo.nombre ELSE complemento.nombre END))) AS tarea_mantto, -- HASTA ACA NO SE DESBORDA LA TABLA
					zmt.nombre AS Pos_Vehiculo_montado_tarea,
					tarea.id_orden_trabajo,
					tarea.id_tarea AS nro_tarea,
					bodega_activo.nro_novedad,
					UPPER(tarea.observacion) AS observacion_tarea_mantto,
					UPPER(detalle_transaccion.observacion_transaccion) AS observacion_transaccion,
					tipo_transaccion.nombre as transaccion,
					UPPER(cal_rep_orig.calidad_repuesto) AS calidad_repuesto_inicial,
					UPPER(parte_tar_teo.nombre) AS parte,
					-- UPPER(zct.nombre) AS Pos_Vehiculo_montado_Transaccion,
					UPPER(CONCAT(usre.nombre,'',usre.apellido)) AS usuario_recibe_id,
					-- UPPER(CONCAT(usreap.nombre,'',usreap.apellido)) AS usuario_revisa_aprueba_id,
					-- (conductor_id) AS conductor, 
					-- UPPER(CONCAT(prov.descripcion)) AS proveedor,
					tipo_transaccion.nombre AS tipo_transaccion,
					-- nro_factura,
					estructura_arbol.id_estructura_activo,
					contenido_transaccion.motivo_id, -- 6 es reencauche
					motivo_transaccion.nombre AS motivo_transaccion,
					est_con_act.nombre AS estado_control_activo,
					detalle_transaccion_padre_id
					,(
						SELECT parte_marca.valor_nuevo FROM marca_activo 
						INNER JOIN parte_marca ON parte_marca.id_parte_marca = marca_activo.id_parte_marca
						INNER JOIN modelo ON modelo.id_modelo = parte_marca.id_modelo
						WHERE id_activo = activo.id_activo and marca_activo.fecha_creacion <= bodega_activo.fecha_creacion 
						ORDER BY marca_activo.fecha_creacion desc 
						LIMIT 1
					) AS Valor_variable_de_control_nueva_del_activo
					/*
					,(
							SELECT valor_desgaste FROM valor_monitoreo_condicion_activo
							WHERE id_activo = activo.id_activo AND id_tarea = tarea.id_tarea
							ORDER BY fecha_creacion DESC
							LIMIT 1
					) AS mm_restantes_de_llanta
					*/
					,0 AS mm_restantes_de_llanta
					, bodega_activo.id_detalle_transaccion
				FROM bodega_activo
				INNER JOIN activo ON activo.id_activo = bodega_activo.id_activo AND activo.id_version_pesv = 1
				-- BUSCAR LA PRIMERA CALIDAD DE REPUESTO DEL HISTORIAL
				LEFT JOIN (
					SELECT calidades_originales.id_activo, calidad_repuesto.nombre AS calidad_repuesto, marca.nombre AS marca
					FROM (
						SELECT id_activo, min(marca_activo.fecha_creacion) AS fecha_creacion
						FROM marca_activo
						GROUP BY id_activo
					) AS calidades_originales
					INNER JOIN marca_activo ON calidades_originales.id_activo = marca_activo.id_activo 
					AND calidades_originales.fecha_creacion = marca_activo.fecha_creacion
					INNER JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = marca_activo.id_calidad_repuesto
					INNER JOIN marca ON marca.id_marca = marca_activo.id_marca
				) AS cal_rep_orig ON cal_rep_orig.id_activo = bodega_activo.id_activo
				LEFT JOIN marca_activo ON marca_activo.id_activo = activo.id_activo AND marca_activo.activate = 1
				LEFT JOIN marca AS marca_actual ON marca_actual.id_marca = marca_activo.id_marca
				INNER JOIN parte ON parte.id_parte = activo.id_parte
				INNER JOIN parte_marca ON parte.id_parte = parte_marca.parte_id and marca_id = activo.marca AND activo.id_parte_marca = parte_marca.id_parte_marca
				LEFT JOIN bodega ON bodega.id_bodega = bodega_activo.id_bodega AND bodega.id_empresa = ".(Yii::$app->user->identity->id_empresa?Yii::$app->user->identity->id_empresa:$parametros['id_empresa'])."
				LEFT JOIN estructura_arbol ON activo.id_estructura_arbol = estructura_arbol.id_estructura_arbol
				LEFT JOIN tarea ON tarea.id_tarea = bodega_activo.id_tarea -- AND tarea.id_orden_trabajo = bodega_activo.nro_orden_trabajo 
				LEFT JOIN tarea_estado ON tarea.id_tarea = tarea_estado.id_tarea AND tarea_estado.id_estado = 7
				LEFT JOIN tarea_politica ON tarea_politica.id_tarea_politica = tarea.id_tarea_politica
				LEFT JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica
				LEFT JOIN accion ON accion.id_accion = tarea_teorica.id_accion
				LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
				LEFT JOIN parte AS parte_tar_teo ON parte_tar_teo.id_parte = tarea_teorica.id_parte
				LEFT JOIN tarea_empleado ON tarea.id_tarea = tarea_empleado.id_tarea AND tarea_empleado.activate = 1
				LEFT JOIN empleado ON tarea_empleado.id_empleado = empleado.id_empleado AND empleado.id_empresa = ".(Yii::$app->user->identity->id_empresa?Yii::$app->user->identity->id_empresa:$parametros['id_empresa'])."
				LEFT JOIN empleado_oficio ON empleado_oficio.id_empleado = empleado.id_empleado
				LEFT JOIN oficio ON oficio.id_oficio = empleado_oficio.id_oficio
				LEFT JOIN zona_maquina AS zmt ON zmt.id_zona_maquina = tarea.id_zona_maquina
				LEFT JOIN detalle_transaccion ON bodega_activo.id_detalle_transaccion = detalle_transaccion.id_detalle_transaccion
				LEFT JOIN tipo_transaccion ON detalle_transaccion.id_tipo_transaccion = tipo_transaccion.id_tipo_transaccion
				LEFT JOIN contenido_transaccion on contenido_transaccion.id_detalle_transaccion = detalle_transaccion.id_detalle_transaccion AND bodega_activo.id_activo = contenido_transaccion.activo_id
				LEFT JOIN motivo_transaccion ON motivo_transaccion.id_motivo_transaccion = contenido_transaccion.motivo_id
				LEFT JOIN estado_control_activos AS est_con_act ON est_con_act.id_estado_control_activos = detalle_transaccion.id_estado_control_activos
				LEFT JOIN calidad_repuesto ON calidad_repuesto.id_calidad_repuesto = contenido_transaccion.id_calidad_repuesto
				LEFT JOIN zona_maquina AS zct ON contenido_transaccion.id_zona_maquina = zct.id_zona_maquina
					AND contenido_transaccion.id_tipo_transaccion = detalle_transaccion.id_tipo_transaccion
				LEFT JOIN marca ON marca.id_marca = contenido_transaccion.marca_remanofactura
				-- LEFT JOIN empleado as usreap ON usreap.id_empleado = detalle_transaccion.usuario_revisa_aprueba_id AND empleado.id_empresa = ".(Yii::$app->user->identity->id_empresa?Yii::$app->user->identity->id_empresa:$parametros['id_empresa'])."
				LEFT JOIN empleado as usre ON usre.id_empleado = detalle_transaccion.usuario_recibe_id
				-- LEFT JOIN proveedor as prov ON prov.id_proveedor = detalle_transaccion.proveedor_id AND empleado.id_empresa = ".(Yii::$app->user->identity->id_empresa?Yii::$app->user->identity->id_empresa:$parametros['id_empresa'])."
				-- LEFT JOIN valor_monitoreo_condicion_activo AS val_mon_con_act ON val_mon_con_act.id_activo = bodega_activo.id_activo AND val_mon_con_act.id_tarea = tarea.id_tarea
				WHERE $fecha $cond_activos $cond_activos_hijo $cond_bodegas
				ORDER BY
					bodega_activo.fecha_creacion
					-- , tarea.fecha_inicio
					-- , tarea.valor_var_actual,
					-- , detalle_transaccion_padre_id
			) AS mov
		"; 
		// exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll(); // echo "<pre>";print_r($result);

		if(!$result){
			return [];
		}

		$i=0;$valor_cierre = '';$fecha_fin = 0;$array_profundidad = [];
		$calidad_repuesto = '';$diferencia_mm = '';
		$array_duracion_parcial_km = [];$array_duracion_parcial_dias = [];$array_diferencia_mm = [];$array_desgaste_acumulado = [];
		$array_posiciones = [];$indice_remanofactura = 0;
		$orden = array(
			'id_activo',
			'activo',
			'bodega_origen',
			'bodega_destino',
			'posicion_en_eje',
			'posicion_absoluta',
			'fecha_creacion',
			'fecha_transaccion',
			'fecha_inicio_tarea',
			'fecha_fin_tarea',
			'marca_remanofactura',
			'Valor_variable_de_control_nueva_del_activo',
			'variable_de_control_mínima_del_activo',
			'valor_de_variable_de_control_nueva_en_el_montaje',
			'Valor_de_activo_nuevo',
			'Valor_de_activo_remanofacturado',
			'kilometraje',
			'calidad_repuesto',
			'Nombre_del_tecnico',
			'oficio',
			'id_tarea_teorica',
			'tarea_mantto',
			'Pos_Vehiculo_montado_tarea',
			'id_orden_trabajo',
			// 'nro_tarea',
			'presion_actual',
			'nro_novedad',
			'observacion_tarea_mantto',
			'transaccion',
			'observacion_transaccion',
			'calidad_repuesto_inicial',
			'estado_control_activo',
			// 'Pos_Vehiculo_montado_Transaccion',
			'usuario_recibe_id',
			// 'usuario_revisa_aprueba_id',
			// 'conductor',
			// 'proveedor',
			'tipo_transaccion',
			// 'nro_factura',
			'id_estructura_activo',
			// 'motivo_id',
			'motivo_transaccion',
			'marca_nueva',
			'marca_temporal',
			'parte',
			'clase_parte',
			'modelo',
			'taxonomia1',
			'taxonomia2',
			'taxonomia3',
			'taxonomia4',
			'taxonomia5',
			'taxonomia6',
			'taxonomia7',
			'duracion_parcial_kms',
			'duracion_parcial_dia',
			'diferencia_mm',
			'mm_restantes_de_llanta',
			'porcentaje_consumo',
			'km/mm',
			'costo_parcial',
			'costo_por_km',
			'costo_por_dia',
			'costo_parcial_mm',
			'Duración_total_por_cada_vida_en_km',
			'Duración_total_por_cada_vida_en_días',
			'mm_desecho',
			'costo_desecho',
			'indice_remanofactura',
			'id_detalle_transaccion',
		);

		$profundidad_inicial = '';
		foreach($result AS $data){
			// echo "<pre>";print_r($data);die;
			$array_data[$i] = $data;

			$array_data[$i]['marca_temporal'] = $data['marca_remanofactura'];	

			// echo $data['taxonomia'];
			if(!empty($data['id_estructura_activo'])){
				$j=1;
				foreach (explode(', ', TRIM($data['taxonomia'],',')) as $key => $taxo) {
				// echo "<pre>";print_r($taxo);
					$array_data[$i]['taxonomia'.$j] = $taxo;
					$j++;
				}
			}else{
				$array_data[$i]['taxonomia1'] = null;
			}

			if($profundidad_inicial == ''){
				$profundidad_inicial = $data['valor_de_variable_de_control_nueva_en_el_montaje'];
			}

			@$array_profundidad[$i] = isset($data['valor_de_variable_de_control_nueva_en_el_montaje'])?$data['valor_de_variable_de_control_nueva_en_el_montaje']:$array_profundidad[$i-1];

			// // if($data['calidad_repuesto'] <> '' && $profundidad_inicial <> ''){
			// echo "<br>".$array_profundidad[$i] .'>'. (isset($array_profundidad[$i-1])?$array_profundidad[$i-1]:$array_profundidad[$i]-1);
			if($array_profundidad[$i] > (isset($array_profundidad[$i-1])?$array_profundidad[$i-1]:$array_profundidad[$i]-1)){
				$profundidad_inicial = isset($data['valor_de_variable_de_control_nueva_en_el_montaje'])?$data['valor_de_variable_de_control_nueva_en_el_montaje']:$array_profundidad[$i];
			}		
			// $array_data[$i]['Valor_variable_de_control_nueva_del_activo'] = $profundidad_inicial;				
			$array_data[$i]['Valor_variable_de_control_nueva_del_activo'] = $data['Valor_variable_de_control_nueva_del_activo'];

			// echo "<br>profundidad_inicial = ".$profundidad_inicial;

			$valor_reencauche = $data['Valor_de_activo_remanofacturado'];

			if($data['Valor_de_activo_remanofacturado'] <> '' && $data['Valor_de_activo_remanofacturado'] <> null){
				$valor_remano = $data['Valor_de_activo_remanofacturado'];
			}
			$array_data[$i]['Valor_de_activo_remanofacturado'] = $valor_remano;

			if($diferencia_mm == ''){
				$diferencia_mm = $data['valor_de_variable_de_control_nueva_en_el_montaje'];
			}

			if(empty($data['valor_de_variable_de_control_nueva_en_el_montaje']))
				@$array_data[$i]['valor_de_variable_de_control_nueva_en_el_montaje'] = $array_data[$i-1]['valor_de_variable_de_control_nueva_en_el_montaje'];

			if($calidad_repuesto == ''){
				$calidad_repuesto = $data['calidad_repuesto_inicial'];
				$array_data[$i]['calidad_repuesto'] = $calidad_repuesto;
			}else{
				// Si el registro tiene calidad repuesto, cambio respecto al anterior registro y es diferente a la calidad inicial en el activo.
				if($data['calidad_repuesto'] <> '' && $calidad_repuesto <> $data['calidad_repuesto'] && $data['calidad_repuesto'] <> $data['calidad_repuesto_inicial']){
					$calidad_repuesto = $data['calidad_repuesto'];
					$indice_remanofactura++;
				}
				// No hay informacion por este registro se hizo antes de los ajustes al modulo
				if(!$data['calidad_repuesto']){
					// $array_data[$i]['calidad_repuesto'] = 'No hay informacion por este registro se hizo antes de los ajustes al modulo';
					$array_data[$i]['calidad_repuesto'] = $data['calidad_repuesto_inicial'];
				}
			}

			// if(isset($id_tarea_calculo) && $data['id_tarea_teorica'] == $id_tarea_calculo){
			$count = count($array_tarea_calculo ?? []);
			if($count>0 && in_array($data['id_tarea_teorica'], $array_tarea_calculo)){
				if($valor_cierre == ''){
					$valor_cierre = $data['kilometraje'];
				}
				$array_data[$i]['duracion_parcial_kms'] = $data['kilometraje'] - $valor_cierre;

				if($fecha_fin == '0'){
					$fecha_fin = $data['fecha_fin_tarea'];
				}
				
				// Quitar horas para calcular solo dias enteros
				$fecha_fin = date("Y-m-d", strtotime($fecha_fin));
				$data['fecha_fin_tarea'] = date("Y-m-d", strtotime($data['fecha_fin_tarea']));
				$datetime1 = date_create($fecha_fin);
				$datetime2 = date_create($data['fecha_fin_tarea']);

				// print_r( $datetime1);
				// print_r( $datetime2);
				
				
				// print_r( date_diff($datetime1, $datetime2));

				$interval = date_diff($datetime1, $datetime2);
				if($interval->format('%R%a') < 0)
					$array_data[$i]['duracion_parcial_dia'] = $interval->format('%R%a');
				else
					$array_data[$i]['duracion_parcial_dia'] = $interval->format('%a');

				if(!empty($array_profundidad[$i-1])){
					$array_data[$i]['diferencia_mm'] = $array_profundidad[$i] > $data['variable_de_control_mínima_del_activo']?$array_profundidad[$i-1] - $array_profundidad[$i]:$array_profundidad[$i-1]-$data['variable_de_control_mínima_del_activo'];
				}else{
					$array_data[$i]['diferencia_mm'] = 0;
				}

				if($array_data[$i]['calidad_repuesto'] == $array_data[$i-1]['calidad_repuesto']){
					$array_desgaste_acumulado[] = $array_data[$i]['diferencia_mm'];
				}

				$array_data[$i]['mm_restantes_de_llanta'] = $array_data[$i]['Valor_variable_de_control_nueva_del_activo'] - array_sum($array_desgaste_acumulado);

				// $array_data[$i]['porcentaje_consumo'] = number_format($data['porcentaje_consumo'],1);
				if($array_data[$i]['Valor_variable_de_control_nueva_del_activo']-$array_data[$i]['variable_de_control_mínima_del_activo'] !=0){
					$array_data[$i]['porcentaje_consumo'] = number_format(100*(1-($array_data[$i]['mm_restantes_de_llanta']-$array_data[$i]['variable_de_control_mínima_del_activo']) / ($array_data[$i]['Valor_variable_de_control_nueva_del_activo']-$array_data[$i]['variable_de_control_mínima_del_activo'])),1);
				}else{
					$array_data[$i]['porcentaje_consumo'] = 0;
				}

				$array_data[$i]['km/mm'] = ($array_data[$i]['diferencia_mm']<>0)?round($array_data[$i]['duracion_parcial_kms'] / (($array_data[$i]['diferencia_mm'] == 0)?1:$array_data[$i]['diferencia_mm']),0):0;

				if($indice_remanofactura>0){
					$array_data[$i]['costo_parcial'] = round(($valor_reencauche / ($profundidad_inicial - $data['variable_de_control_mínima_del_activo'])) * $array_data[$i]['diferencia_mm'],0);
				}else{
					// echo "<br/>Valor_de_activo_nuevo ".$array_data[$i]['Valor_de_activo_nuevo'];
					// echo "<br/>profundidad_inicial ".$profundidad_inicial;
					// echo "<br/>variable_de_control_mínima_del_activo ".$data['variable_de_control_mínima_del_activo'];

					// Si la profundidad actual es igual al valor minimo de uso se da una division por cero
					if($profundidad_inicial - $data['variable_de_control_mínima_del_activo'] > 0){
						// $array_data[$i]['costo_parcial'] = round(($array_data[$i]['Valor_de_activo_remanofacturado'] / ($profundidad_inicial - $data['variable_de_control_mínima_del_activo'])) * $array_data[$i]['diferencia_mm'],0);
						$array_data[$i]['costo_parcial'] = round(($array_data[$i]['Valor_de_activo_remanofacturado'] / ($data['Valor_variable_de_control_nueva_del_activo'] - $data['variable_de_control_mínima_del_activo'])) * $array_data[$i]['diferencia_mm'],0);
					}else{
						$array_data[$i]['costo_parcial'] = '-';
					}
				}

				$array_data[$i]['costo_por_km'] = ($array_data[$i]['duracion_parcial_kms'] > 0)?round((float)$array_data[$i]['costo_parcial']/$array_data[$i]['duracion_parcial_kms'], 2):0;

				$array_data[$i]['costo_por_dia'] = ($array_data[$i]['duracion_parcial_dia']>0)?round((float)$array_data[$i]['costo_parcial']/$array_data[$i]['duracion_parcial_dia'], 2):0;

				$array_data[$i]['costo_parcial_mm'] = ($array_data[$i]['diferencia_mm']>0)?round((float)$array_data[$i]['costo_parcial']/$array_data[$i]['diferencia_mm'], 2):0;
			}else{
				$array_data[$i]['duracion_parcial_kms'] = 0;
				$array_data[$i]['duracion_parcial_dia'] = 0;
				$array_data[$i]['diferencia_mm'] = 0;
				$array_data[$i]['porcentaje_consumo'] = 0;
				$array_data[$i]['km/mm'] = 0;
				$array_data[$i]['costo_parcial'] = 0;
				$array_data[$i]['costo_por_km'] = 0;
				$array_data[$i]['costo_por_dia'] = 0;
				$array_data[$i]['costo_parcial_mm'] = 0;
			}

			if(@$array_data[$i]['calidad_repuesto'] !== @$array_data[$i-1]['calidad_repuesto']){
				$array_desgaste_acumulado = [];
			}

			$valor_cierre = $data['kilometraje'];
			$diferencia_mm = $data['valor_de_variable_de_control_nueva_en_el_montaje'];
			$fecha_fin = $data['fecha_fin_tarea'];

			$this->lista_nodos_taxonomia = [];

			// Ordenar array mediante el array orden
			$desorden = $array_data[$i];
			$ordenado  = array();
			$numItems = count($orden);

			for($cont=0; $cont<$numItems; $cont++) {
				@$ordenado[$orden[$cont]] = $desorden[$orden[$cont]];
			}
			// echo "<pre>array_profundidad";print_r($array_profundidad);
			$array_data[$i] = $ordenado;

			$array_data[$i]['precio_actual'] = null;
			$array_data[$i]['valor_restante'] = null;
			$array_data[$i]['porcentaje_consumo_desgaste'] = null;

			$i++;
		}

		// echo "<pre>";print_r($array_data);
		// CALCULOS DURACIÓN TOTAL POR CADA VIDA
		$array_profundidad = [];
		$indice_array_desmonte = null;
		$id_calidad_repuesto = null;
		$array_data_aux = [];
		foreach($array_data AS $i => $data){
			// echo "<pre>";print_r($data);
			$array_data_aux[$i] = $data;

			$array_duracion_parcial_km[] = $data['duracion_parcial_kms'];
			$array_duracion_parcial_dias[] = $data['duracion_parcial_dia'];
			@$array_profundidad[$i] = isset($data['valor_de_variable_de_control_nueva_en_el_montaje'])?$data['valor_de_variable_de_control_nueva_en_el_montaje']:$array_profundidad[$i-1];

			$count = count($array_tarea_calculo ?? []);
			if($count>0 && in_array($data['id_tarea_teorica'], $array_tarea_calculo)){
				$indice_array_desmonte = $i;
			}

			$count1 = count($array_data ?? []);
			if($indice_array_desmonte && $id_calidad_repuesto !== $data['calidad_repuesto'] || $i==$count1-1){
				if($i==$count1-1){
					if(@!$array_data_aux[$indice_array_desmonte]['id_activo']){
						$indice_array_desmonte = $i;
					}
				}

				$array_data_aux[$indice_array_desmonte]['Duración_total_por_cada_vida_en_km'] = array_sum($array_duracion_parcial_km);
				$array_data_aux[$indice_array_desmonte]['Duración_total_por_cada_vida_en_días'] = array_sum($array_duracion_parcial_dias);
				$array_data_aux[$indice_array_desmonte]['mm_desecho'] = ($array_profundidad[$indice_array_desmonte] > $data['variable_de_control_mínima_del_activo'])?$array_profundidad[$indice_array_desmonte] - $data['variable_de_control_mínima_del_activo']:0;

				if(!$array_data_aux[$indice_array_desmonte]['valor_de_variable_de_control_nueva_en_el_montaje']){
					$array_data_aux[$indice_array_desmonte]['costo_desecho'] = 'Error. Revise profundidad inicial';
				}else{
					if(!$array_data_aux[$indice_array_desmonte]['variable_de_control_mínima_del_activo']){
						$array_data_aux[$indice_array_desmonte]['costo_desecho'] = 'Error. valor de control mínima del activo.';
					}else{
						// Si la profundidad actual es igual al valor minimo de uso se da una division por cero
						if($array_data_aux[$indice_array_desmonte]['Valor_variable_de_control_nueva_del_activo'] - $array_data_aux[$indice_array_desmonte]['variable_de_control_mínima_del_activo'] > 0){
							$array_data_aux[$indice_array_desmonte]['costo_desecho'] = number_format(($array_data_aux[$indice_array_desmonte]['Valor_de_activo_remanofacturado']/($array_data_aux[$indice_array_desmonte]['Valor_variable_de_control_nueva_del_activo'] - $array_data_aux[$indice_array_desmonte]['variable_de_control_mínima_del_activo']))*$array_data_aux[$indice_array_desmonte]['mm_desecho'],1,".","");
						}else{
							$array_data_aux[$indice_array_desmonte]['costo_desecho'] = 0;
						}
					}
				}

				if($i==count($array_data)-1){
					$array_data_aux[$indice_array_desmonte]['indice_remanofactura'] = $indice_remanofactura;
				}

				$array_duracion_parcial_km = [];
				$array_duracion_parcial_dias = [];
				$indice_array_desmonte = null;
			}

			$id_calidad_repuesto = $data['calidad_repuesto'];
		}
		$array_data = $array_data_aux;
// echo "<pre>";print_r($array_data);die;


		// Cuando se consulta solo un activo
		// CALCULOS VALOR ACTIVO EN PROCESO DESGASTE
		$MarcaActivo = MarcaActivo::find()
			->Where('id_activo=:id_activo', [':id_activo' => @$array_data[$i-1]['id_activo']])
			->orderBy('fecha_creacion DESC')
		->All();
		$array_marcas = [];
		foreach($MarcaActivo AS $data_marcaactivo){
			$array_marcas[] = $data_marcaactivo->id_calidad_repuesto;
			$valorMonitoreoCondicionActivos = $data_marcaactivo->activo->valorMonitoreoCondicionActivos;
			if($data_marcaactivo->activate == 1){
				$fecha_ultima_actualizacion = $data_marcaactivo->fecha_creacion;
				$id_sistema_medida = $data_marcaactivo->parteMarca['unidad_medida_id'];
				$valor_actual = $data_marcaactivo->valor_activo;
			}
		}

		if(@$array_marcas[0] != @$array_marcas[1] || @!$valorMonitoreoCondicionActivos){
			$valor_limite_uso = @$array_data[$i-1]['variable_de_control_mínima_del_activo'];
			$variable_ultima_actualizacion = @$array_data[$i-1]['Valor_variable_de_control_nueva_del_activo'];

			$valor_restante = $variable_ultima_actualizacion-$valor_limite_uso;

			$divisor = @($array_data[$i-1]['Valor_variable_de_control_nueva_del_activo']-@$array_data[$i-1]['variable_de_control_mínima_del_activo']);
			@$precio_unidad_medida = $array_data[$i-1]['Valor_de_activo_remanofacturado']/($divisor==0?1:$divisor);
			$valor_actual = $precio_unidad_medida*($variable_ultima_actualizacion-$valor_limite_uso);
			$porcentaje_consumo = number_format((1-($valor_restante)/($divisor?$divisor:1))*100 , 1);
		}else{
			// for($indice=0; $indice<count($valorMonitoreoCondicionActivos);$indice++){
				// // echo"<pre>";print_r($valorMonitoreoCondicionActivos[$indice]->attributes);
				// if($valorMonitoreoCondicionActivos[$indice]->attributes['activate'] == 1){
					// $valor_limite_uso = $valorMonitoreoCondicionActivos[$indice]->attributes['valor_uso_limite'];
					// $fecha_ultima_actualizacion = $valorMonitoreoCondicionActivos[$indice]->tarea->fecha_fin;
					// $variable_ultima_actualizacion = $valorMonitoreoCondicionActivos[$indice]->attributes['valor_desgaste'];
				// }
			// }

			// Volcar data para ordenarla
			$array_data_monitoreo = [];
			foreach($valorMonitoreoCondicionActivos AS $datamonitoreo){
				$array_data_monitoreo[$datamonitoreo->id_tarea] = $datamonitoreo;
			}
			sort($array_data_monitoreo);
			// echo "<pre>array_data_monitoreo ";print_r($array_data_monitoreo);

			foreach($array_data_monitoreo AS $datamonitoreo){
				$valor_limite_uso = $datamonitoreo->valor_uso_limite;
				$fecha_ultima_actualizacion = $datamonitoreo->tarea->fecha_fin;
				$variable_ultima_actualizacion = $datamonitoreo->valor_desgaste;
			}

			$valor_restante = $variable_ultima_actualizacion-$valor_limite_uso;

			$divisor = ($array_data[$i-1]['Valor_variable_de_control_nueva_del_activo']-$array_data[$i-1]['variable_de_control_mínima_del_activo']);
			$precio_unidad_medida = $array_data[$i-1]['Valor_de_activo_remanofacturado']/($divisor==0?1:$divisor);
			$valor_actual = $precio_unidad_medida*($variable_ultima_actualizacion-$valor_limite_uso);
			$porcentaje_consumo = number_format((1-($valor_restante)/($divisor?$divisor:1))*100 , 1);
		}

		@$porcentaje_consumo = ($variable_ultima_actualizacion == @$array_data[$i-1]['Valor_variable_de_control_nueva_del_activo'])?100:$porcentaje_consumo;
		$array_data[count($array_data)-1]['precio_actual'] = round($valor_actual);
		$array_data[count($array_data)-1]['valor_restante'] = ($variable_ultima_actualizacion);
		$array_data[count($array_data)-1]['porcentaje_consumo_desgaste'] = $porcentaje_consumo;

		$URL = $_SERVER['REQUEST_SCHEME'].'://'.$_SERVER["HTTP_HOST"].Yii::$app->request->BaseUrl.'/../cronTab/tabla_temp_transacciones_control_activos.php';
		$curl = curl_init();
		curl_setopt_array($curl, array(
				CURLOPT_URL => $URL,
				// CURLOPT_HEADER => true,
				CURLOPT_RETURNTRANSFER => true,
				// CURLOPT_NOBODY => true,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => array('array_data' => json_encode($array_data), 'id_criterio_calculo' => $parametros['aux_criterio_calculo'])
			)
		);

		$headers = explode("\n", curl_exec($curl));
		// echo "<pre>";print_r($headers);die;
		curl_close($curl);

		return $array_data;
	}

    /*
	* Este metodo se usa buscar las tareas hijas de una tarea dada
	* Retorna array las información de las tareas hijas
    */
	public function hijosTarea($id_tarea_politica = null, $id_activo = null){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

    	if(!isset($id_tarea_politica) && empty($id_tarea_politica))
    		return false;
		
		$join_activo = null;
    	if(isset($id_activo) && !empty($id_activo)){
			$join_activo = 'INNER JOIN tarea AS tar ON tar.id_tarea_politica = tar_pol.id_tarea_politica AND tar.id_activo = '.$id_activo;
		}

        $select = "
			SELECT 
			  tar_pol.id_tarea_politica AS id,
			  CONCAT(upper(accion.nombre),' ',UPPER((CASE WHEN parte.nombre IS NOT NULL THEN parte.nombre ELSE complemento.nombre END))) AS nombre,
			  tar_pol.tarea_politica_padre_id AS parent_id
			FROM tarea_politica AS tar_pol
			INNER JOIN tarea_teorica AS tar_teo ON tar_pol.id_tarea_teorica = tar_teo.id_tarea_teorica
			LEFT JOIN accion ON accion.id_accion = tar_teo.id_accion
			LEFT JOIN parte ON parte.id_parte = tar_teo.id_parte
			LEFT JOIN complemento ON complemento.id_complemento = tar_teo.id_complemento
			$join_activo
			ORDER BY tar_pol.tarea_politica_padre_id, tar_pol.id_tarea_politica
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
		$ramas = $this->buildTree($result, $id_tarea_politica);

		$data = [
			'ids' => trim($this->nodos, ','),
			// 'ramas' => $ramas,
		];

        return $data;
    }

    /*
	* Este metodo se usa buscar las tareas padre de una tarea dada
	* Retorna array las información de las tareas hijas
    */
	public function taxonomiaTareas($id_tarea_politica = null){
		ini_set('memory_limit','256M');
		ini_set('max_execution_time', 3600);
        $select = "
            SELECT 
				est_arb.id_tarea_politica AS id_estructura_arbol,
				est_arb.id_tarea_politica AS nombre,
				est_arb.tarea_politica_padre_id AS estructura_arbol_padre_id,
				0 AS id_estructura_activo
            FROM tarea_politica AS est_arb
            WHERE est_arb.activate = 1
            ORDER BY est_arb.tarea_politica_padre_id, est_arb.id_tarea_politica
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();

		$this->lista_nodos_taxonomia = null;

		$this->buscarPadres($result, $id_tarea_politica);

		// echo "<pre>";print_r($this->lista_nodos_taxonomia);die;
		return $this->lista_nodos_taxonomia;
    }

    /*
	** Este consulta el activo mayor de un activo dado
	** Se utiliza una función almacenada para que realice el calculo
	** Retorna id_estructura del activo padre
    */
	public function activo_mayor($id_estructura_arbol = null){
        $select = "
			SELECT buscar_activo_mayor($id_estructura_arbol)
        "; // exit("<pre>".$select);
		return Yii::$app->db->createCommand($select)->queryScalar();
    }

    /*
	** Este consulta las fechas de las acccion en el modulo ejecucion
	** Retorna la fecha de inicio y terminacion de las tareas
    */
	public function fechasEjecucionTareas($id_orden_trabajo = null, $id_tarea = null, $id_tarea_politica = null, $id_empleado = null){
        $select = "
			SELECT 
			  id_orden_trabajo
			  , id_tarea_politica
			  , id_empleado
			  , max(tarea_ejecucion.fecha_creacion) AS fecha_maxima
			  , min(tarea_ejecucion.fecha_creacion) AS fecha_minima
			FROM tarea_ejecucion
			INNER JOIN causa_parada_tarea_tarea ON causa_parada_tarea_tarea.id_tarea_ejecucion = tarea_ejecucion.id_tarea_ejecucion
			  AND causa_parada_tarea_tarea.id_causa_parada_tarea IN (".Yii::$app->params['causa_parada_tarea_inicializada'].",".Yii::$app->params['causa_parada_tarea_finalizada'].")
			WHERE id_orden_trabajo = $id_orden_trabajo AND id_tarea = $id_tarea AND id_tarea_politica = $id_tarea_politica AND id_empleado = $id_empleado
			GROUP BY id_orden_trabajo, id_tarea_politica, id_empleado
			ORDER BY tarea_ejecucion.id_tarea_ejecucion
        "; // exit("<pre>".$select);
		return Yii::$app->db->createCommand($select)->queryAll();
    }

    /*
	** Este metodo calcula la duracion de una parte incluida en una tarea solicitada
	** Se utiliza una función almacenada para que realice el calculo
	** Retorna valor duracion calculado
    */
	public function duracion_parte($id_activo = null, $id_tarea_politica = null, $id_tarea = null, $id_zona_maquina = null){
        $select = "
			SELECT func_duracion_parte($id_activo, $id_tarea_politica, $id_tarea, $id_zona_maquina)
        "; // exit("<pre>".$select);
		// Yii::error("func_duracion_parte: " . print_r($select, true), "error", "application.controller.VehiculoController");
		return Yii::$app->db->createCommand($select)->queryScalar();
    }

    /*
	** Este metodo para consultar los correos destinatarios
	** Retorna array con info correos
    */
	public function destinatariosCorreos($codigo = null){
		if(!$codigo)
			return [];

		$query = "
			SELECT
				alerta.nombre_alerta, alerta.tiempo_referencia,
				CONCAT(empleado.nombre,' ',empleado.apellido) as nombre_destinatario, empleado.correo_electronico,
				alerta.id_empresa, emp.nombre AS empresa,
				usuario.chat_id_telegram
			FROM alerta
			INNER JOIN alerta_empleado ON alerta.id_alerta = alerta_empleado.id_alerta AND alerta_empleado.activate = 1
			INNER JOIN empleado ON alerta_empleado.id_empleado = empleado.id_empleado  AND empleado.activate = 1 AND empleado.correo_electronico IS NOT NULL AND empleado.correo_electronico <> ''
			LEFT JOIN usuario_empleado ON usuario_empleado.id_empleado = empleado.id_empleado
			LEFT JOIN usuario ON usuario.id = usuario_empleado.id AND usuario.activate = 1
			INNER JOIN empresa AS emp ON alerta.id_empresa = emp.id_empresa AND emp.activate = 1
			WHERE alerta.activate = 1 AND alerta.id_elemento IN (SELECT id_elemento FROM elemento_menu WHERE codigo = $codigo)
		"; // echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
		$array_correos_empresa = [];
		foreach ($result as $value) {
			$array_correos_empresa[$value['id_empresa']]['nombre_alerta'] = $value['nombre_alerta'];
			$array_correos_empresa[$value['id_empresa']]['tiempo_referencia'] = $value['tiempo_referencia'];
			$array_correos_empresa[$value['id_empresa']]['empresa'] = $value['empresa'];
			$array_correos_empresa[$value['id_empresa']]['destinatarios'][$value['correo_electronico']] = $value['nombre_destinatario'];
			$array_correos_empresa[$value['id_empresa']]['telegram'][$value['chat_id_telegram']] = $value['chat_id_telegram'];
		}
		return $array_correos_empresa;		
	}

    /*
	** Este metodo para consultar confiabilidad de las tareas tomando en cuenta una orden de trabajo
	** Retorna array con info correos
    */
	public function dataConfiabilidad($id_orden_trabajo=null, $id_tarea=null, $porcentaje_confiabilidad=100){
		if(!$id_orden_trabajo)
			return [];

		$cond_tarea = '';
		if($id_tarea){
			$cond_tarea = ' AND tarea.id_tarea = '.$id_tarea;
			
		}

		//obtener informacion ordenes donde la confiabilidad es baja
		$sql = "
			SELECT 
				tareas.*
				, UPPER(cargo.nombre) AS cargo
				, UPPER(CONCAT(usuario.id_usuario,' - ',TRIM(empleado.nombre),' ',TRIM(empleado.apellido))) AS usuario
				/*
				,(
				  SELECT
					UPPER(GROUP_CONCAT('<p>',cargo.nombre,' - ',CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido),'</p>') ORDER BY cargo.nombre SEPARATOR ''))
				  FROM tarea_empleado
				  INNER JOIN empleado ON empleado.id_empleado = tarea_empleado.id_empleado
				  INNER JOIN empleado_cargo ON empleado_cargo.id_empleado = empleado.id_empleado
				  INNER JOIN cargo ON cargo.id_cargo = empleado_cargo.id_cargo
				  WHERE tarea_empleado.activate = 1 AND tarea_empleado.id_tarea = tarea.id_tarea
				) AS empleados
				*/
				,tarea_politica.id_politica
				,sistema_medida.nombre AS variable_control
				,tarea.valor_var_actual
				,tarea.duracion_parte
				,frecuencia.valor AS frecuencia
				,tarea.id_orden_trabajo
				,tarea.fecha_fin
				,(tarea.duracion_parte/frecuencia.valor)*100 AS confiabilidad
			FROM (
				SELECT 
					UPPER(activo.codigo) AS codigo, 
					UPPER(CONCAT(accion.nombre,' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN TRIM(parte.nombre) ELSE TRIM(complemento.nombre) END)) AS tarea,
					zona_maquina.nombre AS zona_maquina,
					UPPER(causa_basica.nombre) AS causa_basica,
					UPPER(causa_inmediata.nombre) AS causa_inmediata,
					max(tarea.id_tarea) AS ultima_tarea
				FROM tarea
				INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1
				INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1
				INNER JOIN tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica  AND tarea_teorica.activate = 1
				INNER JOIN accion ON accion.id_accion = tarea_teorica.id_accion
				LEFT JOIN parte ON parte.id_parte = tarea_teorica.id_parte
				LEFT JOIN complemento ON complemento.id_complemento = tarea_teorica.id_complemento
				INNER JOIN activo on activo.id_activo = tarea.id_activo
				INNER JOIN zona_maquina ON zona_maquina.id_zona_maquina = tarea.id_zona_maquina
				LEFT JOIN causa_basica ON causa_basica.id_causa_basica = tarea.id_causa_basica
				LEFT JOIN causa_inmediata ON causa_inmediata.id_causa_inmediata = tarea.id_causa_inmediata
				WHERE tarea.id_orden_trabajo = $id_orden_trabajo $cond_tarea
				GROUP BY 1,2,3
			) AS tareas
			INNER JOIN tarea ON tarea.id_tarea = tareas.ultima_tarea $cond_tarea
			INNER JOIN tarea_politica ON tarea.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica.activate = 1
			INNER JOIN orden_trabajo_estado ON tarea.id_orden_trabajo = orden_trabajo_estado.id_orden_trabajo AND orden_trabajo_estado.activate = 1
			LEFT JOIN tarea_politica_frecuencia ON tarea_politica_frecuencia.id_tarea_politica = tarea_politica.id_tarea_politica AND tarea_politica_frecuencia.activate = 1
			LEFT JOIN frecuencia ON frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia
			LEFT JOIN sistema_medida ON sistema_medida.id_sistema_medida = frecuencia.id_sistema_medida
			INNER JOIN tarea_estado ON tarea_estado.id_tarea = tarea.id_tarea and tarea_estado.activate = 1
			INNER JOIN usuario_empleado ON usuario_empleado.id = tarea_estado.usuario_id
			INNER JOIN usuario ON usuario.id = usuario_empleado.id
			INNER JOIN empleado ON empleado.id_empleado = usuario_empleado.id_empleado
			INNER JOIN empleado_cargo ON empleado_cargo.id_empleado = empleado.id_empleado
			INNER JOIN cargo ON cargo.id_cargo = empleado_cargo.id_cargo
			WHERE tarea.id_orden_trabajo = $id_orden_trabajo AND tarea_politica.id_politica <> 3 AND ((tarea.duracion_parte/frecuencia.valor)*100) < ".$porcentaje_confiabilidad."
			ORDER BY 1,2,3
		"; // echo"<pre>".$sql;die;
		return Yii::$app->db->createCommand($sql)->queryAll();
	}

	/*
	**INICIO DE MÉTODOS DEL MÓDULO DE COMPORTAMIENTO HUMANO
	*/

	/*
	** Este metodo es para consultar la definicion de pruebas bajo parámetros
    */
	public function definicionPrueba($filtros=null,$proceso=null,$condicion=null){
		$cond='';
		if($filtros){
			foreach ($filtros as $key => $value) {
				if($value){
					if($key=='id_elemento'){
	                    $cond.='';
	                }else{
	                    if($key == 'codigo')
	                        $key = 'definicion_prueba.'.$key;
	                    if($key == 'nombre')
	                        $key = 'definicion_prueba.'.$key;
	                    if($key == 'id_clase_documento')
	                        $key = 'clase_documento.'.$key;
	                    if($key == 'id_cargo')
	                        $key = 'cargo.'.$key;
	                    if($key == 'id_tematica')
	                        $key = 'tematica.'.$key;
	                    $cond.= $key ." = '".$value."' AND ";
	                }
				}
			}
			$cond = TRIM($cond, ' AND ');
		}

		if($cond)
			$cond="where ".$cond;

		if($proceso=="index")
			$cond.=" group by definicion_prueba.id_definicion_prueba";

		// if($proceso=="formulario")
		// 	$cond="where ".$condicion;

        $query = "
			SELECT
				definicion_prueba.id_definicion_prueba,
				definicion_prueba.codigo,
				definicion_prueba.nombre,
				clase_documento.nombre AS tipo_prueba,
				tematica.id_tematica as id_seccion,
				tematica.nombre as seccion,
				campo.id_campo,
				campo.label as pregunta,
				ele_men_cam_def_pru.peso AS peso_campo,
				campo.tipo_campo,
				campo.imagen,
				opcion.nombre AS opción,
				campo_opcion.opcion_correcta,
				cargo.nombre AS cargo
			from definicion_prueba
			inner join clase_documento ON clase_documento.id_clase_documento = definicion_prueba.id_tipo_prueba AND clase_documento.activate=1
			inner join ele_men_cam_def_pru ON ele_men_cam_def_pru.id_definicion_prueba = definicion_prueba.id_definicion_prueba
			-- inner join definicion_prueba_tematica ON definicion_prueba_tematica.id_definicion_prueba = definicion_prueba.id_definicion_prueba
			inner join campo ON ele_men_cam_def_pru.id_campo = campo.id_campo AND campo.activate=1
			inner join tematica ON tematica.id_tematica = campo.id_tematica AND tematica.activate=1 
			inner join campo_opcion ON campo_opcion.id_campo = campo.id_campo
			inner join opcion ON campo_opcion.id_opcion = opcion.id_opcion AND opcion.activate=1 
			left join campo_cargo ON campo_cargo.id_campo = campo.id_campo
			left join cargo on cargo.id_cargo = campo_cargo.id_cargo ".$cond; 

		// echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();

		$array_data = [];
		foreach ($result as $value) {
			$array_data[$value['id_campo']]['pregunta'] = $value['pregunta'];
			$array_data[$value['id_campo']]['opciones'][$value['opción']] = $value['opción'];
			$array_data[$value['id_campo']]['opciones'][$value['opción']] = $value['opcion_correcta'];
			$array_data[$value['id_campo']]['imagen'] = $value['imagen'];
		}

		if($proceso!="formulario"){
			return $result;
		}else{
			return $array_data;
		}
    }

    /*
	** Este metodo es para consultar las preguntas segun campos y temáticas
    */
	public function preguntasPrueba($tematica,$cargos){
		$query="
		SELECT  
		 	campo_cargo.cargos, 
		 	campo.id_campo, 
		 	campo.label as pregunta, 
		 	campo.imagen, 
		 	campo.tipo_campo, 
		 	opcion.nombre as opcion,
		 	campo_opcion.opcion_correcta
		FROM (
			select
				id_campo,
				GROUP_CONCAT(id_cargo ORDER BY id_cargo SEPARATOR ',') AS cargos
			from campo_cargo
			where 
			id_cargo IN (".$cargos.") and 
			activate = 1
			group by id_campo
		) AS campo_cargo 
		INNER JOIN campo ON campo.id_campo = campo_cargo.id_campo AND campo.activate = 1 
		INNER JOIN tematica ON tematica.id_tematica = campo.id_tematica AND tematica.activate=1 AND tematica.id_tematica=campo.id_tematica 
		LEFT JOIN campo_opcion ON campo_opcion.id_campo = campo.id_campo
		LEFT JOIN opcion ON campo_opcion.id_opcion = opcion.id_opcion AND opcion.activate=1 
		WHERE cargos='".$cargos."' AND tematica.id_tematica= ".$tematica; 
		// echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();

		$array_data = [];
		foreach ($result as $value) {
			$array_data[$value['id_campo']]['pregunta'] = $value['pregunta'];

			if($value['tipo_campo']!='tablabasica' && $value['tipo_campo']!='datetime'){
				$array_data[$value['id_campo']]['opciones'][$value['opcion']] = $value['opcion'];
				$array_data[$value['id_campo']]['opciones'][$value['opcion']] = $value['opcion_correcta'];				
			}

			$array_data[$value['id_campo']]['imagen'] = $value['imagen'];
			$array_data[$value['id_campo']]['tipo_pregunta'] = $value['imagen'];
			$array_data[$value['id_campo']]['tipo_campo'] = $value['tipo_campo'];
		}

		return $array_data;
    }

    /*
	** Este metodo es para consultar consolidado respuestas pruebas realizadas
    */
	public function RespuestasPrueba($id_definicion_prueba = null, $id_persona_evaluada = null){
		$inner = '';
		if($id_persona_evaluada){
			$cond_evaluado = "AND prueba.id_evaluado = $id_persona_evaluada";
		}

		$query = "
			SELECT
				definicion_prueba.id_definicion_prueba
				, prueba.id_prueba
				, prueba.tipo_prueba
				, definicion_prueba.nombre AS nombre_prueba
				, tematica
				, campo.id_campo
				, campo.tipo_campo
				, campo
				, resultado_prueba_campo.id_resultado_prueba_campo
				, valor
				, count(valor) AS repeticiones
			FROM resultado_prueba_campo
			INNER JOIN definicion_prueba ON definicion_prueba.id_definicion_prueba = resultado_prueba_campo.id_definicion_prueba
			INNER JOIN prueba ON prueba.id_prueba = resultado_prueba_campo.id_prueba $cond_evaluado
			INNER JOIN campo ON campo.id_campo = resultado_prueba_campo.id_campo
			WHERE resultado_prueba_campo.id_definicion_prueba= $id_definicion_prueba AND resultado_prueba_campo.id_empresa = ".Yii::$app->user->identity->id_empresa."
			GROUP BY
				definicion_prueba.nombre
				, tematica
				, campo.id_campo
				, campo.tipo_campo
				, campo
				, valor
			ORDER BY resultado_prueba_campo.campo
		"; 
		// echo"<pre>".$query;die;
		$result = Yii::$app->db->createCommand($query)->queryAll();
// echo "<pre>";print_r($result);die;
		$array_data = [];$array_resp_checkbox = [];
		foreach ($result as $value) {
			if($value['tipo_campo'] == 'checkbox'){
				$array_resp_checkbox[$value['nombre_prueba']][$value['tematica']][$value['valor']] = [
					'tipo_campo' => $value['tipo_campo'],
					'pregunta' => $value['campo'],
					// 'respuesta' => $value['valor'],
				];
			} else {
				$array_data[$value['nombre_prueba']]['tipo_prueba'] = $value['tipo_prueba'];
				$array_data[$value['nombre_prueba']][$value['tematica']][$value['valor']] = [
					'tipo_campo' => $value['tipo_campo'],
					'id_pregunta' => $value['id_campo'],
					'pregunta' => $value['campo'],
					'respuesta' => $value['valor'],
					'repeticiones' => $value['repeticiones'],
				];
			}
		}

		// Consolidar cantidad respuestas por pregunta
		foreach($array_resp_checkbox AS $nombre_prueba => $dataprueba){
			$repeticiones = [];
			foreach($dataprueba AS $nombre_tematica => $datatematica){
				foreach($datatematica AS $resp_pregunta => $datapregunta){
					$respuestas_pregunta = explode('||', $resp_pregunta);
					foreach($respuestas_pregunta AS $dataseleccion){
						if($repeticiones[$nombre_prueba][$nombre_tematica][$dataseleccion] == $dataseleccion){
							$repeticiones[$nombre_prueba][$nombre_tematica][$dataseleccion][] = $dataseleccion;
						}else{
							$repeticiones[$nombre_prueba][$nombre_tematica][$dataseleccion][] = $dataseleccion;
							$array_data[$nombre_prueba][$nombre_tematica][$dataseleccion] = $datapregunta;
							$array_data[$nombre_prueba][$nombre_tematica][$dataseleccion]['respuesta'] = $dataseleccion;
							$array_data[$nombre_prueba][$nombre_tematica][$dataseleccion]['repeticiones'] = count($repeticiones[$nombre_prueba][$nombre_tematica][$dataseleccion]);
						}
					}
				}
			}
		}

		return $array_data;
    }

    /*
	** Este metodo es para consultar una tabla dada
    */
	public function consultarTabla($tabla=null, $campos=null, $condicion=null){
		if(!$tabla){
			return [];
		}
		$query="SELECT $campos FROM $tabla $condicion"; 
		$result = Yii::$app->db->createCommand($query)->queryAll();
// echo "<pre>";print_r($result);// die;
		return $result;
    }

    /*
	** Este metodo es para consultar los costos asociados a una orden de trabajo
    */
	public function consultarCostosOt($id_oren_trabajo=null){
		$query = "
			SELECT 
			  tip_tra.nombre AS f350_id_tipo_docto
			  , det_tra_par.fecha_transaccion AS f470_id_fecha
			  , det_tra_par.codigo_doc AS nro_documento
			  , det_tra_par.id_detalle_transaccion_parte AS orden_interno
			  , par.referencia_inteligente AS f120_referencia
			  , par.nombre AS f120_descripcion
			  , par_mar.referencia_alterna AS f121_id_ext1_detalle
			  , sis_med.nombre AS unidad_medida
			  , con_tra_par.cantidad AS f470_cant_1
			  , con_tra_par.cantidad * CASE WHEN con_tra_par.precio_unitario THEN con_tra_par.precio_unitario ELSE 0 END AS valor_total
			  , det_tra_par_pad.codigo_doc AS f350_referencia
			  , det_tra_par.observacion_transaccion AS f350_notas  
			  , tar.id_tarea AS f470_notas
			  , '' AS f470_rowid_mov_inv_base_nota
			  , tar_pol.id_tarea_teorica AS tarea
			  , concat(emp_cre.nombre, '',emp_cre.apellido) AS generador_rot
			FROM tarea AS tar
			INNER JOIN tarea_politica as tar_pol ON tar.id_tarea_politica = tar_pol.id_tarea_politica
			INNER JOIN tarea_parte_marca AS tar_par_mar ON tar.id_tarea = tar_par_mar.id_tarea AND tar_par_mar.activate = 1
			INNER JOIN parte_marca AS par_mar ON par_mar.id_parte_marca = tar_par_mar .id_parte_marca AND par_mar.activate = 1
			INNER JOIN parte AS par ON par_mar.parte_id = par.id_parte
			LEFT JOIN sistema_medida AS sis_med ON sis_med.id_sistema_medida = par.unidad_medida_compra_id
			INNER JOIN detalle_transaccion_parte AS det_tra_par ON det_tra_par.orden_trabajo_id = tar.id_orden_trabajo 
				AND det_tra_par.id_tipo_transaccion = ".Yii::$app->params['id_tipo_transaccion_salida_almacen']."
				AND det_tra_par.id_estado_documento_transaccion = 3 -- Salida que sea cumplida
				AND det_tra_par.activate = 1
			INNER JOIN tipo_transaccion AS tip_tra ON tip_tra.id_tipo_transaccion = det_tra_par.id_tipo_transaccion
			INNER JOIN contenido_transaccion_parte AS con_tra_par ON 
			det_tra_par.id_detalle_transaccion_parte = con_tra_par.id_detalle_transaccion_parte
			AND det_tra_par.id_tipo_transaccion = con_tra_par.id_tipo_transaccion
			AND con_tra_par.activate = 1
			LEFT JOIN detalle_transaccion_parte AS det_tra_par_pad ON det_tra_par_pad.id_detalle_transaccion_parte = det_tra_par.detalle_transaccion_parte_padre_id
			LEFT JOIN usuario AS cre ON cre.id = det_tra_par_pad.usuario_id
			LEFT JOIN usuario_empleado AS usu_emp_cre ON usu_emp_cre.id = cre.id
			LEFT JOIN empleado AS emp_cre ON emp_cre.id_empleado = usu_emp_cre.id_empleado
			WHERE tar.id_orden_trabajo = $id_oren_trabajo
		"; 
		$result = Yii::$app->db->createCommand($query)->queryAll();
// echo "<pre>";print_r($result);// die;
		return $result;
    }

    /*
	** Este metodo es para consultar los consumos realizados para los activos
	** Se usa en pronosticos
    */
	public function tareascerradasweibull($param_busqueda=null){
		set_time_limit(0);
		ini_set('memory_limit','1024M');
		// echo"<pre>";print_r($param_busqueda); die;

		// consulta por tareas
		$cond = '';
		if(!empty($param_busqueda)){
			foreach ($param_busqueda as $key => $value) {
				if($key == 'id_tipo_activo')
					$key = 'activo.'.$key;
				if($key == 'id_activo')
					$key = 'act.'.$key;
				if($key == 'codigo')
					$key = 'act.'.$key;
				if($key == 'id_parte')
					$key = 'par.'.$key;
				if($key == 'referencia_inteligente')
					$key = 'par.'.$key;
				if($key == 'id_tarea_politica')
					$key = 'tar_pol.'.$key;
				if($key == 'id_zona_maquina')
					$key = 'zon.'.$key;
				if($key == 'id_politica')
					$key = 'pol.'.$key;

				if($value){
					if($key == 'fecha_inicio' && $param_busqueda['fecha_final']){
						$cond.= "(tar.fecha_inicio between '".$param_busqueda['fecha_inicio']."' AND '".$param_busqueda['fecha_final']."') AND ";
					}

					if($key == 'fecha_inicio' && !$param_busqueda['fecha_final']){
						$cond.= "tar.fecha_inicio = '".$value."' AND ";
					}

					if($key == 'fecha_final' && !$param_busqueda['fecha_inicio']){
						$cond.= "tar.fecha_inicio <= '".$value."' AND ";
					}

					if($key != 'fecha_inicio' && $key != 'fecha_final')
						$cond.= $key." = '".$value."' AND ";
				}
			}
		}

		if($cond !='')
			$cond = "AND ".trim($cond, 'AND ');

		$temp = "
			DROP TABLE IF EXISTS `temp_table_weibull_".str_replace(Yii::$app->params['PrefijoEmpresa'].'-','',Yii::$app->user->identity->id_usuario)."`;
			CREATE TABLE IF NOT EXISTS `temp_table_weibull_".str_replace(Yii::$app->params['PrefijoEmpresa'].'-','',Yii::$app->user->identity->id_usuario)."` AS (
				SELECT DISTINCT 
					TRIM(act.codigo) AS codigo
					, (cla_act.nombre) AS clase_activo
					, par.referencia_inteligente
					, (par.nombre) AS parte
					, (CONCAT(TRIM(acc.nombre),' ',(CASE WHEN TRIM(par.nombre) IS NOT NULL THEN TRIM(par.nombre) ELSE TRIM(com.nombre) END))) AS tarea
					, tar.fecha_inicio AS fecha_inicio
					, EXTRACT(YEAR FROM tar.fecha_inicio) AS año_inicio
					, EXTRACT(MONTH FROM tar.fecha_inicio) AS mes_inicio
					, EXTRACT(WEEK FROM tar.fecha_inicio) AS semana_inicio
					, EXTRACT(DAY FROM tar.fecha_inicio) AS día_inicio
					, (zon.nombre) AS zona_maquina
					, var_ctrl.id_variable_control
					, (var_ctrl.nombre) AS variable_generacion_programa_mtto
					, ROUND(tar.duracion_parte) AS duracion
					, (est_arb.taxonomia) AS taxonomia_parte
					, tar_pol.id_tarea_politica
					, zon.id_zona_maquina
					, act.id_activo
					, cla_act.id_clase_activo
				/*
					, tar_teo.id_tarea_teorica
					, tar.valor_var_actual AS valor_variable
					, (pol.nombre) AS politica
					, CASE 
						WHEN tar_par_mar.cantidad_cierre IS NULL THEN 0 
						ELSE tar_par_mar.cantidad_cierre
					END AS cantidad_parte_usada
					, ultimos_costos.ultimo_costo 
				*/

				FROM tarea AS tar
				INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tar.id_tarea AND tar_est.activate = 1
					AND tar_est.id_estado = ".Yii::$app->params['estado_cierre']."
				INNER JOIN tarea_politica AS tar_pol ON tar_pol.id_tarea_politica = tar.id_tarea_politica
				INNER JOIN tarea_teorica AS tar_teo ON tar_teo.id_tarea_teorica = tar_pol.id_tarea_teorica 
				INNER JOIN accion AS acc ON acc.id_accion = tar_teo.id_accion 
				LEFT JOIN parte AS par ON par.id_parte = tar_teo.id_parte
				LEFT JOIN parte_marca AS par_mar ON par_mar.parte_id = par.id_parte AND par_mar.activate = 1
				LEFT JOIN complemento AS com ON com.id_complemento = tar_teo.id_complemento 
				INNER JOIN zona_maquina AS zon ON zon.id_zona_maquina = tar.id_zona_maquina
				INNER JOIN activo AS act ON act.id_activo = tar.id_activo AND act.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
				INNER JOIN parte_marca AS par_mar_act ON par_mar_act.parte_id = act.id_parte
				  AND par_mar_act.id_parte_marca = act.id_parte_marca
				LEFT JOIN clase_activo AS cla_act ON cla_act.id_clase_activo = par_mar_act.id_clase_activo
				INNER JOIN variable_control AS var_ctrl ON var_ctrl.id_variable_control = tar.id_variable_control
/*
				LEFT JOIN politica AS pol ON pol.id_politica = tar_pol.id_politica
				LEFT JOIN tarea_parte_marca AS tar_par_mar ON tar_par_mar.id_tarea = tar.id_tarea AND tar_par_mar.id_parte_marca = par_mar.id_parte_marca AND tar_par_mar.activate = 1
				LEFT JOIN (
					SELECT A.parte_id, precio_unitario AS ultimo_costo 
					FROM (
						SELECT 
							max(id_contenido_transaccion_parte) as id_contenido_transaccion_parte
							, parte_id
						FROM contenido_transaccion_parte
						INNER JOIN parte_marca ON contenido_transaccion_parte.parte_marca_id = parte_marca.id_parte_marca
						WHERE precio_unitario IS NOT NULL
						GROUP BY parte_id
					) as A
					INNER JOIN contenido_transaccion_parte ON contenido_transaccion_parte.id_contenido_transaccion_parte = A.id_contenido_transaccion_parte
					AND contenido_transaccion_parte.precio_unitario IS NOT NULL
				) ultimos_costos ON ultimos_costos.parte_id = par_mar.parte_id
*/
				LEFT JOIN estructura_arbol AS est_arb ON est_arb.id_estructura_arbol = par.id_estructura_arbol
				WHERE tar.activate = 1 $cond
				ORDER BY tar.fecha_inicio ASC
			);
		";
		// echo "<pre>";print_r($temp);
		Yii::$app->db->createCommand($temp)->execute();	

		$query = "
			SELECT * FROM `temp_table_weibull_".str_replace(Yii::$app->params['PrefijoEmpresa'].'-','',Yii::$app->user->identity->id_usuario)."`
		";
		// echo"<pre>".$query;die;
		$array_data = Yii::$app->db->createCommand($query)->queryAll();
		// echo "<pre>";print_r($array_data);die;
		return $array_data;
	}

	/*
	** Este metodo es para consultar la definicion de pruebas bajo parámetros
    */
	public function consultaTablasPropias($tabla, $campos = null, $cond = null, $idelemento=null){
		$query = "
			SELECT
				camp_form.id_campo_formulario
				, camp_form.nombre
				-- , camp_form.nombre_campo
				, camp_form.formula
				, CASE
				WHEN camp_form.formula IS NOT NULL AND camp_form.formula <> '' THEN camp_form.formula
				ELSE camp_form.nombre_campo
				END AS nombre_campo
				, camp_form.id_formulario_atributo
				, camp_form.orden
				, form_atri.nombre AS campo
				, form_atri.tipo
				, form_atri.texto_ayuda
				, form_atri.nombre_tabladb
				, form_atri.campo_tabladb
			FROM formulario AS form
			INNER JOIN campo_formulario AS camp_form ON camp_form.id_formulario = form.id_formulario AND camp_form.activate = 1
			LEFT JOIN formulario_atributo AS form_atri ON form_atri.id_formulario_atributo = camp_form.id_formulario_atributo
			  AND form_atri.activate = 1
			WHERE form.id_elemento = ".$idelemento." AND form.id_empresa = ".Yii::$app->user->identity->id_empresa." AND form.activate = 1
			ORDER BY camp_form.orden;
		";
		// echo"<pre>".$query;die;
		$lista_campos = [];$lista_join = [];
		$result = Yii::$app->db->createCommand($query)->queryAll();		
		foreach ($result as $key => $datacolumnas) {
			if($datacolumnas['tipo']){
				$listcampo = '';
				if($datacolumnas['tipo'] == 'tablabasica'){
					$lista_campos['id_'.$datacolumnas['nombre_tabladb']] = $datacolumnas['nombre_tabladb'].".id_".$datacolumnas['nombre_tabladb'];

					foreach(explode(',', $datacolumnas['campo_tabladb']) AS $dcampo){
						$listcampo.= $datacolumnas['nombre_tabladb'].'.'.$dcampo.",' - ',";
					}
					$listcampo = 'CONCAT('.TRIM($listcampo,",' - ',").')';
					$lista_campos[$datacolumnas['nombre_campo']] = $listcampo." AS ".$datacolumnas['nombre_campo'];

					$lista_join[$datacolumnas['nombre_tabladb']] = "
						LEFT JOIN ".$datacolumnas['nombre_tabladb']." ON ".$datacolumnas['nombre_tabladb'].".id_".str_replace($findme,'',$datacolumnas['nombre_tabladb'])." = $tabla.id_".$datacolumnas['nombre_tabladb']."
					";
				}
				
				if($datacolumnas['tipo'] == 'tablaempresa'){
					$lista_campos['id_'.$datacolumnas['nombre_tabladb']] = $datacolumnas['nombre_tabladb'].".id_".$datacolumnas['nombre_tabladb'];
					$lista_campos[$datacolumnas['nombre_tabladb']] = $datacolumnas['nombre_tabladb'].".".$datacolumnas['campo_tabladb'];

					$lista_join[$datacolumnas['nombre_tabladb']] = "
						LEFT JOIN ".$datacolumnas['nombre_tabladb']." ON ".$datacolumnas['nombre_tabladb'].".id_".str_replace($findme,'',$datacolumnas['nombre_tabladb'])." = $tabla.id_".$datacolumnas['nombre_tabladb']."
					";
				}

				if($datacolumnas['tipo'] == 'select'){
					$lista_campos['id_'.$datacolumnas['nombre_campo']]="opcam_$datacolumnas[id_campo_formulario].id_opcion_formulario_atributo AS id_".$datacolumnas['nombre_campo'];

					$lista_campos[$datacolumnas['nombre_campo']]="opcam_$datacolumnas[id_campo_formulario]".$datacolumnas['columna'].".nombre AS ".$datacolumnas['nombre_campo'];

					$lista_join['opcion_formulario_atributo'.$datacolumnas['id_campo_formulario']] = "
						LEFT JOIN opcion_formulario_atributo AS opcam_$datacolumnas[id_campo_formulario] ON opcam_$datacolumnas[id_campo_formulario].id_opcion_formulario_atributo = $tabla.id_".$datacolumnas['nombre_campo']."
					";
				}

				if($datacolumnas['tipo'] == 'datetime'){
					$lista_campos[$datacolumnas['nombre_campo']]=$tabla.'.'.$datacolumnas['nombre_campo'];
				}
			} else {
				if(!$datacolumnas['formula'])
					$lista_campos[$datacolumnas['nombre_campo']]=$tabla.'.'.$datacolumnas['nombre_campo'];
				else
					$lista_campos[$datacolumnas['nombre_campo']]=$datacolumnas['nombre_campo'].' AS "'.$datacolumnas['nombre'].'"';
			}
		}

// echo "<pre>";
// print_r($lista_campos);
// print_r($lista_join);
// die;

		$select = "
			SELECT * FROM (
				SELECT
					$tabla.id_$tabla
					, ".implode(', ',$lista_campos)."
					, $tabla.activate
				FROM $tabla
				".implode("\n",$lista_join)."
			) AS registros
		";
		// echo"<pre>".$select;die;
		$result = Yii::$app->db->createCommand($select)->queryAll();

		if(!$result){
			$array_data[0][str_replace('propia','',$tabla)] = 'Sin registros';
		}

		$i=0;
		foreach ($result as $key => $value) {
			foreach($value AS $idcol => $datacol){
				if($idcol == 'usuario_id'){
					$idcol = 'usuario_creador';
					$datacol = $this->usuarioCreador($datacol)['usuario'];
				}
				if($idcol == 'activate'){
					$array_data[$i][$idcol] = $datacol;

					// $idcol = 'estado';
					// $datacol = Yii::$app->params['estado_registro'][$datacol];
				}
				
				$array_data[$i][$idcol] = $datacol;
			}
			$i++;
		}
/*
		$tabla = strtolower($tabla);
		$cad_cond = null;
		if($cond){
			unset($cond['r']);			

			$cad_filtro = null;
			foreach($cond AS $idcampofiltro => $datafiltros){
				if($datafiltros){
					$cad_filtro.="UPPER($idcampofiltro) like UPPER('%$datafiltros%') AND ";
				}
			}
			if($cad_filtro)
				$cad_cond = 'WHERE '.TRIM($cad_filtro,' AND ');

		}else{
			$cad_cond = null;
		}

		$findme   = 'id_campo_formulario_';
		$query = "
			SELECT DISTINCT 
				COLUMN_NAME AS columna,
				-- CASE WHEN form_atri.nombre_tabladb  = 'clase_activo' THEN REPLACE(COLUMN_NAME, 'clase_parte', 'clase_activo') ELSE COLUMN_NAME END AS columna,
				camp_form.id_formulario_atributo, 
				form_atri.nombre_tabladb, 
				form_atri.tipo
			FROM INFORMATION_SCHEMA.COLUMNS
			LEFT JOIN campo_formulario AS camp_form ON COLUMN_NAME = camp_form.nombre_campo 
				OR (camp_form.id_formulario_atributo IS NOT NULL AND COLUMN_NAME = CONCAT('$findme',camp_form.nombre_campo))
			LEFT JOIN formulario_atributo AS form_atri ON form_atri.id_formulario_atributo = camp_form.id_formulario_atributo
			WHERE TABLE_NAME = '$tabla' AND camp_form.id_campo_formulario IS NOT NULL AND camp_form.orden > 0
			ORDER BY camp_form.orden;
		";
		// echo"<pre>".$query;die;
		$lista_campos = [];$lista_join = '';
		$result = Yii::$app->db->createCommand($query)->queryAll();		
		foreach ($result as $key => $datacolumnas) {
			$mystring = $datacolumnas['columna'];
			if (strpos($mystring, $findme) === false) {
				$lista_campos[$datacolumnas['columna']]=$tabla.".".$datacolumnas['columna'];
			} else {
				if($datacolumnas['nombre_tabladb']){
					if($datacolumnas['tipo'] == 'tablabasica'){
						$lista_campos[$datacolumnas['columna']]=$datacolumnas['nombre_tabladb'].".nombre AS ".$datacolumnas['columna'];

						$lista_join.="
							LEFT JOIN ".$datacolumnas['nombre_tabladb']." ON ".$datacolumnas['nombre_tabladb'].".id_".str_replace($findme,'',$datacolumnas['columna'])." = $tabla.".str_replace($findme,'id_',$mystring)."
						";
					}else{
						$lista_campos[$datacolumnas['columna']]=$tabla.".".$datacolumnas['columna'];

						$lista_join.="
							LEFT JOIN ".$datacolumnas['nombre_tabladb']." ON ".$datacolumnas['nombre_tabladb'].".id_".str_replace($findme,'',$datacolumnas['nombre_tabladb'])." = $tabla.".str_replace($findme,'id_',$mystring)."
						";
					}
				}else{
					if($datacolumnas['tipo'] == 'select'){
						$lista_campos[$datacolumnas['columna']]="opcam".$datacolumnas['columna'].".nombre AS ".$datacolumnas['columna'];
					}

					$lista_join.="
						LEFT JOIN campo_formulario AS camp".$datacolumnas['columna']." ON camp".$datacolumnas['columna'].".id_campo_formulario = $tabla.".$datacolumnas['columna']."
						LEFT JOIN opcion_formulario_atributo AS opcam".$datacolumnas['columna']." ON opcam".$datacolumnas['columna'].".id_formulario_atributo = camp".$datacolumnas['columna'].".id_formulario_atributo
							AND opcam".$datacolumnas['columna'].".id_opcion_formulario_atributo = $tabla.".str_replace($findme,'',$mystring)."
					";
				}
			}
		}

		$select = "
			SELECT * FROM (
				SELECT
					$tabla.id_$tabla
					, ".implode(',',$lista_campos)."
					, $tabla.activate
				FROM $tabla
				$lista_join
			) AS registros
			$cad_cond
		";
		// echo"<pre>".$select;die;
		$result = Yii::$app->db->createCommand($select)->queryAll();

		if(!$result){
			$array_data[0][str_replace('propia','',$tabla)] = 'Sin registros';
		}

		$i=0;
		foreach ($result as $key => $value) {
			foreach($value AS $idcol => $datacol){
				if($idcol == 'usuario_id'){
					$idcol = 'usuario_creador';
					$datacol = $this->usuarioCreador($datacol)['usuario'];
				}
				if($idcol == 'activate'){
					$array_data[$i][$idcol] = $datacol;

					// $idcol = 'estado';
					// $datacol = Yii::$app->params['estado_registro'][$datacol];
				}
				
				$array_data[$i][$idcol] = $datacol;
			}
			$i++;
		}
*/
		// echo "<pre>array_data ";print_r($array_data);die;
		return $array_data;
    }

    public function estructuraArbolNormaIso(){
        // https://www.jstree.com/api/#/?f=$.jstree.defaults.core.data
        // https://github.com/yii-dream-team/yii2-jstree

        $select = "
			SELECT 
				id_arbol_norma_iso AS id,
				upper(codigo) AS codigo,
				upper(nombre) AS nombre,
				CASE WHEN arbol_norma_iso_padre_id <> 0 THEN arbol_norma_iso_padre_id 
				ELSE -1 END AS elemento_padre_id,
				link,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['normaiso']."' AS icon,
				activate,
				CAST(REGEXP_SUBSTR(upper(codigo), '[0-9]+') AS UNSIGNED) AS codigo_orden
			FROM arbol_norma_iso
			UNION
			SELECT 
				-1 AS id,
				'TAXONO' AS codigo,
				'TAXONOMÍA ÁRBOL NORMA ISO' AS nombre,
				NULL elemento_padre_id,
				NULL link,
				'".Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['normaiso']."' AS icon,
				1 AS activate,
				0 AS codigo_orden
			ORDER BY elemento_padre_id, codigo_orden, codigo
        "; // exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result as $key => $value) {
			$sub_data = [];
            $sub_data['id'] = $value['id'];
            $sub_data['text'] = $value['codigo'].' - '.$value['nombre'];
            $sub_data['icon'] = $value['icon'];
            $sub_data['parent_id'] = $value['elemento_padre_id'];

			if($value['activate'] == 0){
				$sub_data['icon'] = Yii::$app->params['iconos'][Yii::$app->user->identity->id_empresa]['inactividad_activo'];
				// $sub_data['state'] = ['disabled' => true];
			}

            $sub_data['a_attr'] = [
				"link" => $value['link'],
				"ondblclick" => "cargarFormulario('".$value['link']."')",
				"data-activo" => $value['activate'],
				"title" => $value['activate']==0?'Nodo inactivo': null,
				"style" => $value['activate']==0?"background: #840002; color: #FFFFFF":null,
			];
            $data[] = $sub_data;
        }

        foreach ($data as $key => &$value) {
            $output[$value['id']] = &$value;
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                $output[$value['parent_id']]['children'][] = &$value;
            }
        }

        foreach ($data as $key => &$value) {
            if($value['parent_id'] && isset($output[$value['parent_id']])){
                unset($data[$key]);
            }
        }

		// Se ordena alfabeticamente.
		if($data[0]['children']){
			$array_aux = [];
			foreach($data[0]['children'] as $key => &$value){
				$array_aux["'".trim($value['text']).$value['id']."'"] =  $value;
			}
		
			ksort($array_aux);
			$j=0;
			foreach($array_aux as $key => &$value){	
				$data[0]['children'][$j] = $value;
				$j++;
			}
		}
        return $data;
    }

    public function reporteAutogestionPESV($anio=null){
        $select = "
			SELECT
			  empresa.nombre
			  , empresa.identificacion
			  , empresa.direccion
			  , empresa.telefono
			  , empresa.celular
			  , CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido)) AS representante_legal
			  , empresa.id_misionalidad
			  , empresa.id_tamano_organizacion
			  , activo_propios.tipo AS tipo_vehiculos_desplazamiento_laboral_propios
			  , activo_propios.cantidad AS cant_vehiculos_desplazamiento_laboral_propios
			  , activo_contratista.tipo AS tipo_vehiculos_contratistas
			  , activo_contratista.cantidad AS cant_vehiculos_contratistas
			  , activo_tercerizado.tipo AS tipo_vehiculos_tercerizados
			  , activo_tercerizado.cantidad AS cant_vehiculos_tercerizados
			  , actor_vial.tipo_actor_vial
			  , actor_vial.cantidad AS cantidad_actor_vial
			  , terceros.tipo AS tipo_tercero
			  , terceros.cantidad AS cantidad_tercero
			  , infracciones.codigo AS codigo_infraccion
			  , infracciones.tipo AS tipo_infraccion
			  , infracciones.cantidad AS cantidad_infraccion
			  , lider_implementacion_pesv.nombre AS lider_implementacion_pesv
			  , auditor.nombre AS auditor_pesv
			  , objetivos_metas.nombre AS objetivos_metas
			  , programas_gestion.nombre AS programas_gestion_riesgos_factores
			  , auditoria_interna.nombre AS auditoria_interna
			  , indicadores.nombre AS indicadores
			FROM empresa
			INNER JOIN version_pesv ON version_pesv.id_empresa = empresa.id_empresa AND $anio BETWEEN EXTRACT(YEAR FROM version_pesv.fecha_inicio) AND EXTRACT(YEAR FROM version_pesv.fecha_fin)
			LEFT JOIN empleado ON empleado.id_empleado = empresa.id_empleado_representante_legal AND empleado.id_empresa = empresa.id_empresa			
				AND $anio BETWEEN EXTRACT(YEAR FROM empleado.fecha_ingreso) AND  CASE WHEN empleado.fecha_retiro IS NULL THEN $anio ELSE EXTRACT(YEAR FROM empleado.fecha_retiro) END
			LEFT JOIN (
				SELECT
					empleado.id_empresa
					, actor_vial.nombre AS tipo_actor_vial
					, count(id_empleado) AS cantidad
				FROM empleado 
				INNER JOIN actor_vial ON actor_vial.id_actor_vial = empleado.id_actor_vial AND actor_vial.id_empresa = empleado.id_empresa
				WHERE empleado.id_empresa = ".Yii::$app->user->identity->id_empresa." AND empleado.id_actor_vial IS NOT NULL
					AND $anio BETWEEN EXTRACT(YEAR FROM empleado.fecha_ingreso) AND CASE WHEN empleado.fecha_retiro IS NULL THEN $anio ELSE EXTRACT(YEAR FROM empleado.fecha_retiro) END
				GROUP BY 1, 2
			) AS actor_vial ON actor_vial.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT
					id_empresa
					, tipo_contrato.nombre AS tipo
					, count(id_empleado) AS cantidad
				FROM empleado
				INNER JOIN tipo_contrato ON tipo_contrato.id_tipo_contrato = empleado.id_tipo_contrato AND tipo_contrato.id_tipo_contrato IN (1,6)
				WHERE empleado.id_empresa = ".Yii::$app->user->identity->id_empresa."
					AND $anio BETWEEN EXTRACT(YEAR FROM empleado.fecha_ingreso) AND CASE WHEN empleado.fecha_retiro IS NULL THEN $anio ELSE EXTRACT(YEAR FROM empleado.fecha_retiro) END
				GROUP BY 1, 2
			) AS terceros ON terceros.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT
					id_version_pesv
					, id_clase_propietario AS tipo
					, count(id_activo) AS cantidad
				FROM activo
				WHERE activate= 1 AND id_clase_propietario = 1 AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
					AND $anio BETWEEN EXTRACT(YEAR FROM activo.fecha_inicio_operacion) AND CASE WHEN activo.fecha_desincorporacion IS NULL THEN $anio ELSE EXTRACT(YEAR FROM activo.fecha_desincorporacion) END
			) AS activo_propios ON activo_propios.id_version_pesv = version_pesv.id_version_pesv
			LEFT JOIN (
				SELECT
					id_version_pesv
					, id_clase_propietario AS tipo
					, count(id_activo) AS cantidad
				FROM activo
				WHERE activate= 1 AND id_clase_propietario = 2 AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
					AND $anio BETWEEN EXTRACT(YEAR FROM activo.fecha_inicio_operacion) AND CASE WHEN activo.fecha_desincorporacion IS NULL THEN $anio ELSE EXTRACT(YEAR FROM activo.fecha_desincorporacion) END
			) AS activo_contratista ON activo_contratista.id_version_pesv = version_pesv.id_version_pesv
			LEFT JOIN (
				SELECT
					id_version_pesv
					, id_clase_propietario AS tipo
					, count(id_activo) AS cantidad
				FROM activo
				WHERE activate= 1 AND id_clase_propietario = 3 AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
					AND $anio BETWEEN EXTRACT(YEAR FROM activo.fecha_inicio_operacion) AND CASE WHEN activo.fecha_desincorporacion IS NULL THEN $anio ELSE EXTRACT(YEAR FROM activo.fecha_desincorporacion) END
			) AS activo_tercerizado ON activo_tercerizado.id_version_pesv = version_pesv.id_version_pesv
			LEFT JOIN (
				SELECT
					clase_documento.id_empresa
					, clase_documento.codigo AS codigo
					, clase_documento.nombre AS tipo
					, count(documento.id_documento) AS cantidad
				FROM clase_documento 
				INNER JOIN documento ON documento.id_clase_documento = clase_documento.id_clase_documento AND clase_documento.activate = 1
				WHERE documento.id_empleado IS NOT NULL AND clase_documento.id_empresa = ".Yii::$app->user->identity->id_empresa." AND pestana_formulario = 11
					AND EXTRACT(YEAR FROM documento.fecha_creacion) = $anio
				GROUP BY 1,2,3
			) AS infracciones ON infracciones.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 1'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS lider_implementacion_pesv ON lider_implementacion_pesv.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 7'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS objetivos_metas ON objetivos_metas.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 8'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS programas_gestion ON programas_gestion.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 20-4'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS indicadores ON indicadores.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 22-1'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS auditor ON auditor.id_empresa = empresa.id_empresa
			LEFT JOIN (
				SELECT 
					id_empresa, link, doc_doc_ext.nombre
				FROM arbol_norma_iso
				INNER JOIN documento_documento_externo AS doc_doc_ext ON doc_doc_ext.id_documento_externo = REPLACE(SUBSTR(link, LOCATE('&id_documento_norma_iso=', link)), '&id_documento_norma_iso=', '')
				WHERE id_empresa = ".Yii::$app->user->identity->id_empresa." AND doc_doc_ext.activate = 1 AND arbol_norma_iso.activate = 1 AND arbol_norma_iso.codigo = 'PASO 22-2'
					AND EXTRACT(YEAR FROM doc_doc_ext.fecha_creacion) = $anio
			) AS auditoria_interna ON auditoria_interna.id_empresa = empresa.id_empresa
			WHERE empresa.id_empresa = ".Yii::$app->user->identity->id_empresa."
        "; 
		// exit("<pre>".$select);
        $result = Yii::$app->db->createCommand($select)->queryAll();
        $data = [];
        foreach ($result AS $key => $value) {
			$data['empresa'] = [
				'nombre' => $value['nombre'],
				'identificacion' => $value['identificacion'],
				'direccion' => $value['direccion'],
				'celular' => $value['celular'],
				'telefono' => $value['telefono'],
				'representante_legal' => $value['representante_legal'],
				'misionalidad' => Yii::$app->params['misionalidad'][$value['id_misionalidad']],
				'tamano_organizacion' => Yii::$app->params['tamano_organizacion'][$value['id_tamano_organizacion']]
			];

			$data['vehiculo_propios'] = [
				'tipo_vehiculos_desplazamiento_laboral_propios' => Yii::$app->params['array_clase_propietario'][$value['tipo_vehiculos_desplazamiento_laboral_propios']],
				'cant_vehiculos_desplazamiento_laboral_propios' => $value['cant_vehiculos_desplazamiento_laboral_propios'],
			];

			$data['vehiculo_contratistas'] = [
				'tipo_vehiculos_contratistas' => Yii::$app->params['array_clase_propietario'][$value['tipo_vehiculos_contratistas']],
				'cant_vehiculos_contratistas' => $value['cant_vehiculos_contratistas'],
			];

			$data['vehiculo_tercerizados'] = [
				'tipo_vehiculos_tercerizados' => Yii::$app->params['array_clase_propietario'][$value['tipo_vehiculos_tercerizados']],
				'cant_vehiculos_tercerizados' => $value['cant_vehiculos_tercerizados'],
			];

			$data['actor_vial'][$value['tipo_actor_vial']] = [
				'Tipo' => $value['tipo_actor_vial'],
				'Cantidad' => $value['cantidad_actor_vial'],
			];

			$data['tercero'][$value['tipo_tercero']] = [
				'Tipo' => $value['tipo_tercero'],
				'Cantidad' => $value['cantidad_tercero'],
			];

			$data['infracciones'][$value['codigo_infraccion']] = [
				'Código' => $value['codigo_infraccion'],
				'Tipo' => $value['tipo_infraccion'],
				'Cantidad' => $value['cantidad_infraccion'],
			];

			$data['documentacion'] = [
				'Lider Implementacion PESV' => $value['lider_implementacion_pesv'],
				'Auditor PESV' => $value['auditor_pesv'],
				'Objetivos y Metas' => $value['objetivos_metas'],
				'Programas Gestión Riesgos Factores' => $value['programas_gestion_riesgos_factores'],
				'Auditoria Interna' => $value['auditoria_interna'],
				'Indicadores' => $value['indicadores'],
			];
		}

		return $data;
    }

	public function lista_orden_compra(){
        $query = (new Query())
            ->select([
                'nro_orden_servicio' => 'documento.nombre',
                'nro_orden_trabajo' => 'id_orden',
                'descripcion' => "upper(documento.descripcion)",
                'fecha_fin' => "upper(tarea.fecha_fin)",
                'placa' => "upper(activo.placa)",
            ])
            ->from('documento')
            ->join('INNER JOIN', 'tarea', 'tarea.id_orden_trabajo = documento.id_orden')
            ->join('INNER JOIN', 'activo', ' activo.id_activo = tarea.id_activo AND activo.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
            ->andFilterWhere(['=', 'documento.tipo', 20])
            ->andFilterWhere(['=', 'documento.activate', 1])
			->groupBy('nro_orden_servicio, nro_orden_trabajo, descripcion');
        $array_data = [];$registros = 0;
        foreach ($query->all() as $key => $value) {
			$productos = explode('"PRODUCTOS":[{', $value['descripcion'])[1];
			$productos = explode(',', explode('}],"PERMISOS":', $productos)[0]);

			$data = explode(',', $value['descripcion']);
			// echo "<pre>";print_r($data);
			foreach ($data as $id => $desc) { // echo "<pre>";print_r($desc);
				$campo = explode(':',  $desc);
				if($campo[0] == '"IVA"'){
					$val_iva = str_replace('"', '', $campo[1]);
				}
				if($campo[0] == '"DESCUENTO"'){
					$val_descuento = str_replace('"', '', $campo[1]);
				}	
				if($campo[0] == '"OBSERVACION"'){
					$val_observacion = str_replace('}', '', str_replace('"', '', $campo[1]));
				}
			}

			$indice = 0;
			foreach ($productos as $key_productos => $data_productos) {
				// echo "<pre>";print_r(str_replace('{', '', $data_productos));
				$data = explode(':',str_replace('{', '', $data_productos));
				if($data[0] == '"PARTE"'){
					$registros++;
				}
				$array_data[$registros]['nro_orden_servicio'] = $value['nro_orden_servicio'];
				$array_data[$registros]['nro_orden_trabajo'] = $value['nro_orden_trabajo'];
				$proveedor = explode(',', explode(',"PRODUCTOS":', explode('"PROVEEDOR":', $value['descripcion'])[1])[0]);
				$array_data[$registros]['proveedor'] = explode(':', str_replace('{', '', $proveedor[0]))[1];
				$array_data[$registros][$data[0]] = str_replace('}', '', $data[1]);
				$array_data[$registros]['iva'] = $val_iva;
				$array_data[$registros]['descuento'] = $val_descuento;
				$array_data[$registros]['observacion'] = $val_observacion;
				$array_data[$registros]['fecha_fin'] = $value['fecha_fin'];
				$array_data[$registros]['placa'] = $value['placa'];
			}
        }
        // echo "<pre>";print_r($array_data);die;
		return $array_data;
	}

    public function consultaCostoParte($id_parte, $id_parte_marca, $doc){
		$TipoTransaccion = TipoTransaccion::findOne(['codigo' => $doc, 'uso' => 'PARTE']);
		// echo "<pre>";print_r($TipoTransaccion->attributes);die;
		// Este metodo obtiene en valor con iva y sin iva
		$costos_promedio = $this->inventarioCostosParte($id_parte, $id_parte_marca);
		// echo "<pre>";print_r($costos_promedio);die;

		$select = "
			SELECT * FROM (
				-- consulta inventario
				SELECT
					inventario.fecha_transaccion
					, inventario.id_parte_marca
					, inventario.precio_con_iva
					, inventario.costo_promedio
					, proveedor.descripcion AS proveedor 
				FROM inventario
				LEFT JOIN parte_marca_ubicacion ON parte_marca_ubicacion.parte_marca_id = inventario.id_parte_marca AND parte_marca_ubicacion.activate = 1
				LEFT JOIN proveedor ON proveedor.id_proveedor = parte_marca_ubicacion.id_proveedor
				WHERE 
					inventario.activate = 1 
					AND inventario.id_parte_marca = $id_parte_marca

				UNION ALL

				-- consulta en transacciones
				SELECT
					detalle_transaccion_parte.fecha_transaccion
					, contenido_transaccion_parte.parte_marca_id
					, (contenido_transaccion_parte.valor_total_con_iva/contenido_transaccion_parte.cantidad) AS precio_con_iva
					, '".$costos_promedio['costo_promedio']."' AS costo_promedio
					, proveedor.descripcion AS proveedor 
				FROM contenido_transaccion_parte
				INNER JOIN detalle_transaccion_parte ON detalle_transaccion_parte.id_detalle_transaccion_parte = contenido_transaccion_parte.id_detalle_transaccion_parte
				LEFT JOIN parte_marca_ubicacion ON parte_marca_ubicacion.parte_marca_id = contenido_transaccion_parte.parte_marca_id AND parte_marca_ubicacion.activate = 1
				LEFT JOIN proveedor ON proveedor.id_proveedor = parte_marca_ubicacion.id_proveedor
				WHERE 
					contenido_transaccion_parte.activate = 1
					AND contenido_transaccion_parte.id_tipo_transaccion = ".$TipoTransaccion->attributes['id_tipo_transaccion']."
					AND contenido_transaccion_parte.parte_marca_id = $id_parte_marca
			) AS union_resultado
			ORDER BY fecha_transaccion DESC
			LIMIT 1;
		";
		// exit("<pre>".$select);
        return $result = Yii::$app->db->createCommand($select)->queryAll();
    }
}