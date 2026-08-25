<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Tarea;
use yii\db\Query;

use yii\data\Pagination; //I added this in my attempts

/**
 * TareasSolicitadasActivos represents the model behind the search form of `app\models\Tarea`.
 */
class TareasSolicitadasActivosSearch extends tarea
{
	public $codigo;
	public $parte;
	public $codigo_extension;
	public $tarea;
	public $fecha_requerida;
	public $mes_fecha_inicio;
	public $dia_fecha_inicio;
	public $nombre_dia;
	public $modo_deteccion;
	public $prioridad;
	public $subproceso;
	public $zona_maquina;
	public $posible_responsable_daño;
	public $empleado;
	public $tiempo_caracterizacion;
	public $tiempo_planeacion;
	public $tiempo_cierre;
	public $estado;
	public $frecuencia;
	public $agrupacion_tarea;
	public $tipo_politica;
	public $politica;
	public $valor_variable;
	public $nro_revision;
	public $novedad;
	public $nro_novedad;
	public $empleado_reporta_novedad;
	public $observacion_novedad;
	public $motivo_causa_parada;
	public $solicitud_infomante;
	public $id_estructura_arbol;
	public $responsable;
	public $duracion;
	public $usuario_creador;
	public $id_tarea_solicitada;
	public $fecha_solicitud_novedad;
	public $estado_operatividad;
	public $activo;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea','id_tarea_politica','id_solicitud_trabajo','mes_fecha_inicio','dia_fecha_inicio','nro_revision','nro_novedad','solicitud_infomante'], 'integer'],
            [['id_tarea','id_tarea_politica','id_solicitud_trabajo','codigo','parte','tarea','activo'], 'safe'],
			[[
				'codigo','parte','tarea','fecha_creacion','fecha_propuesta','fecha_inicio','fecha_requerida','nombre_dia','modo_deteccion','prioridad','subproceso','zona_maquina',
				'posible_responsable_daño','empleado','tiempo_caracterizacion','tiempo_planeacion','tiempo_cierre','observacion','estado','frecuencia','agrupacion_tarea','tipo_politica',
				'politica','valor_variable','novedad','empleado_reporta_novedad','observacion_novedad','motivo_causa_parada','id_estructura_arbol','responsable','duracion','usuario_creador','id_tarea_solicitada',
				'fecha_solicitud_novedad','estado_operatividad','activo','codigo_extension'
			], 'string'],
        ];		
		
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
		// echo "<pre>";print_r($params); die;
		$condicion_bavanzada = '';
		if(isset($params['condicion_bavanzada']) && $params['condicion_bavanzada']){
			foreach($params['condicion_bavanzada'] AS $key => $valor){
				if($key == 'id_solicitud_trabajo')
					$key = 'tar.'.$key;

				if($key == 'fecha_inicio')
					$key = 'tar.'.$key;	

				if($key == 'fecha_final')
					$key = 'tar.'.$key;	

				if($key == 'id_tipo_activo')
					$key = 'act.'.$key;	

				if($key == 'id_activo')
					$key = 'act.'.$key;

				if($key == 'id_politica')
					$key = 'tar_pol.'.$key;

				if($key == 'id_tarea_politica')
					$key = 'tar.'.$key;

				if($key == 'id_estado')
					$key = 'tar_est.'.$key;

				if($key == 'modo_deteccion')
					$key = 'tar.'.$key;

				if($key == 'id_tarea')
					$key = 'tar_teo.'.$key;

				if($key == 'id_empleado')
					$key = 'tec.'.$key;

				if($valor){
					if($key == 'tar.fecha_inicio' || $key == 'tar.fecha_final'){
						if($key == 'tar.fecha_inicio' && $params['condicion_bavanzada']['fecha_final']){
							$condicion_bavanzada.= "(CAST(tar.fecha_inicio AS date) between '".$params['condicion_bavanzada']['fecha_inicio']."' AND '".$params['condicion_bavanzada']['fecha_final']."') AND ";
						}
						if($key == 'tar.fecha_inicio' && !$params['condicion_bavanzada']['fecha_final']){
							$condicion_bavanzada.= "CAST($key AS date) = '".$valor."' AND ";
						}

						if($key == 'tar.fecha_final' && !$params['condicion_bavanzada']['fecha_inicio']){
							$condicion_bavanzada.= "CAST($key AS date) = '".$valor."' AND ";
						}
					}else{
						if($key == 'id_estructura_arbol'){
							$ids = (new Consultas)->hijosNodo('TAXONOMIA', $valor);
							$condicion_bavanzada.= "par.$key IN (".$ids['ids'].")";
						} else {
							if($key == 'id_clasificacion' && $params['condicion_bavanzada']['id_estructura_arbol']){
								$condicion_bavanzada.= ' AND '.$key .' = '.$valor.' AND ';
							}else{
								$condicion_bavanzada.= $key .' = '.$valor.' AND ';
							}
						}
					}
				}
			}
			if($condicion_bavanzada)
				$condicion_bavanzada = ' AND '.TRIM(TRIM($condicion_bavanzada, ''), ' AND');
		}

		// Descartar tareas preventivas sino se da dado el permiso definido
		if(!$params['permisos'][19]){
			$condicion_bavanzada.=' AND tar_pol.id_politica NOT IN (1,2)';
		}
		
		// Descartar cerradas preventivas sino se da dado el permiso definido
		if(!$params['permisos'][25]){
			$condicion_bavanzada.=' AND tar_est.id_estado <> '.Yii::$app->params['estado_cierre'];
		}

		$cad_condicion = '';
		if(isset($params['condicion'])){
			$cad_condicion = ' AND '.$params['condicion'];
		}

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

		$query = (new Query())
	        ->select([
	        	'id_tarea' => 'tar.id_tarea',
	        	'id_tarea_politica' => 'tar.id_tarea_politica',
				'id_solicitud_trabajo' => "tar.id_solicitud_trabajo",
	        	// 'id_activo' => 'act.id_activo',
	        	'codigo' => 'TRIM(act.codigo)',
				'activo' => 'act.nombre',
				'parte' => "CONCAT(trim(par.nombre),'\n <b>(',par.id_parte,')</b>')",
				'codigo_extension' => 'partmarc.referencia_alterna',
	        	'tarea' => "CONCAT(upper(acc.nombre),' ',UPPER(CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END),'.\n <b>(',tar_teo.id_tarea_teorica,')</b>')",
				'fecha_creacion' => 'tar.fecha_creacion',
				'fecha_propuesta' => 'tar.fecha_propuesta',
	        	'fecha_inicio' => 'tar.fecha_inicio',
	        	'fecha_requerida' => 'tar.fecha_fin',
				'mes_fecha_inicio' => "EXTRACT(month FROM tar.fecha_inicio)",
				'dia_fecha_inicio' => "EXTRACT(day FROM tar.fecha_inicio)",
				'nombre_dia' => "(ELT(WEEKDAY(tar.fecha_inicio) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'))",
				'modo_deteccion' => 'mod_det.nombre',
				// // 'id_prioridad' => 'pri.id_prioridad',
				'prioridad' => 'pri.nombre',
				// // 'id_sintoma' => 'sin.id_sintoma',
				'sintoma' => 'sin.nombre',
				// // 'id_subproceso' => 'sub.id_subproceso',			
				'subproceso' => 'sub.nombre',
				// // 'id_causa_basica' => 'tar.id_causa_basica',
				'causa_basica' => 'cau.nombre',
																									  
				// // 'id_zona_maquina' => 'tar.id_zona_maquina',
				'zona_maquina' => 'zon.nombre',
				// // 'id_responsable' => 'tar.id_responsable',
				'posible_responsable_daño' => "CONCAT(emp.nombre,' ',emp.apellido)",
				'empleado' => "CONCAT(tec.nombre,' ',tec.apellido)",
				// // 'cargo' => 'car.nombre',
				'tiempo_caracterizacion' => 
				"CONCAT(
				  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
				  ,':',
				  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
				)",
				'tiempo_planeacion' => 'tar_emp.tiempo_planeacion',
				'tiempo_cierre' => 'tar_emp.tiempo_cierre',
				'observacion' => 'tar.observacion',
				'id_estado' => 'tar_est.id_estado',
				"estado" => "est.nombre",
				'frecuencia' => "CONCAT(fre.nombre, '(',fre.valor,')')",
				'agrupacion_tarea' => 'agrupador_tareas.nombre',
				'tipo_politica' => 'tip_pol.nombre',
				'politica' => "(select nombre from politica where id_politica = tar.id_politica)",
				'valor_variable' => 'tar.valor_var_actual',
				'nro_revision' => 'alis.nro_revision',
				'nro_novedad' => 'tar.id_alistamiento',
				'novedad' => 'alis.novedad',
				'empleado_reporta_novedad' => "CONCAT(rep_nov.nombre,' ',rep_nov.apellido)",
				'observacion_novedad' => "TRIM(alis.instruccion_recibida)",
				'motivo_causa_parada' => 'cau_par_tar.nombre',
				'solicitud_infomante' => 'sol_tra.id_solicitud_infomante',
				'id_estructura_arbol' => 'par.id_estructura_arbol',
				'responsable' => "CONCAT(resp.nombre,' ',resp.apellido)",
				'duracion' => "tar.duracion_parte",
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

			->join('LEFT JOIN', 'tarea_parte_marca AS tarpartmarc', 'par.id_parte = tarpartmarc.id_parte AND tarpartmarc.id_tarea = tar.id_tarea AND tarpartmarc.activate = 1 AND tarpartmarc.aprobado = 1')
			->join('LEFT JOIN', 'parte_marca AS partmarc', 'partmarc.id_parte_marca = tarpartmarc.id_parte_marca AND tarpartmarc.id_parte = partmarc.parte_id')

			->join('LEFT JOIN', 'complemento AS com', 'com.id_complemento = tar_teo.id_complemento')
			->JOIN('LEFT JOIN', 'agrupador_tareas', 'agrupador_tareas.id_agrupador_tareas = tar_teo.agrupacion_tarea')
	        ->join('INNER JOIN', 'prioridad AS pri', 'pri.id_prioridad = tar.id_prioridad')
	        ->join('INNER JOIN', 'sintoma AS sin', 'sin.id_sintoma = tar.id_sintoma')
	        ->join('LEFT JOIN', 'subproceso AS sub', 'sub.id_subproceso = tar.id_subproceso')
	        ->join('INNER JOIN', 'causa_basica AS cau', 'cau.id_causa_basica = tar.id_causa_basica')
	        ->join('INNER JOIN', 'zona_maquina AS zon', 'zon.id_zona_maquina = tar.id_zona_maquina')
	        // ->join('LEFT JOIN', 'plan_trabajo AS pla_tra', 'pla_tra.id_plan_trabajo = tar.id_plan_trabajo')
	        ->join('INNER JOIN', 'activo AS act', 'act.id_activo = tar.id_activo AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
	        ->join('LEFT JOIN', 'empleado AS emp', 'emp.id_empleado = tar.id_responsable AND emp.id_empresa = '.Yii::$app->user->identity->id_empresa)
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
			->join('LEFT JOIN', 'temporal_table_estado_operatividad AS temp_tabl_esta_opera', 'temp_tabl_esta_opera.activo_id = tar.id_activo')
	        ->where("tar.activate = 1 $condicion_bavanzada $cad_condicion");

		// add conditions that should always apply here
		$dataProvider = new ActiveDataProvider([
			'query' => $query,
			'sort' => [
				'attributes' => [
					'id_tarea' => [
						'asc' => ['id_tarea' => SORT_ASC,],
						'desc' => ['id_tarea' => SORT_DESC,],
					],
					'id_tarea_politica' => [
						'asc' => ['id_tarea_politica' => SORT_ASC,],
						'desc' => ['id_tarea_politica' => SORT_DESC,],
					],
					'id_solicitud_trabajo' => [
						'asc' => ['id_solicitud_trabajo' => SORT_ASC,],
						'desc' => ['id_solicitud_trabajo' => SORT_DESC,],
					],	
					'codigo' => [
						'asc' => ['codigo' => SORT_ASC,],
						'desc' => ['codigo' => SORT_DESC,],
					],
					'parte' => [
						'asc' => ['parte' => SORT_ASC,],
						'desc' => ['parte' => SORT_DESC,],
					],
					'codigo_extension' => [
						'asc' => ['codigo_extension' => SORT_ASC,],
						'desc' => ['codigo_extension' => SORT_DESC,],
					],	
					'activo' => [
						'asc' => ['activo' => SORT_ASC,],
						'desc' => ['activo' => SORT_DESC,],
					],
					'tarea' => [
						'asc' => ['tarea' => SORT_ASC,],
						'desc' => ['tarea' => SORT_DESC,],
					],
					'fecha_propuesta' => [
						'asc' => ['fecha_propuesta' => SORT_ASC,],
						'desc' => ['fecha_propuesta' => SORT_DESC,],
					],
					'fecha_creacion' => [
						'asc' => ['fecha_creacion' => SORT_ASC,],
						'desc' => ['fecha_creacion' => SORT_DESC,],
					],
					'fecha_inicio' => [
						'asc' => ['fecha_inicio' => SORT_ASC,],
						'desc' => ['fecha_inicio' => SORT_DESC,],
					],
					'fecha_requerida' => [
						'asc' => ['fecha_requerida' => SORT_ASC,],
						'desc' => ['fecha_requerida' => SORT_DESC,],
					],
					'mes_fecha_inicio' => [
						'asc' => ['mes_fecha_inicio' => SORT_ASC,],
						'desc' => ['mes_fecha_inicio' => SORT_DESC,],
					],
					'dia_fecha_inicio' => [
						'asc' => ['dia_fecha_inicio' => SORT_ASC,],
						'desc' => ['dia_fecha_inicio' => SORT_DESC,],
					],
					'nombre_dia' => [
						'asc' => ['nombre_dia' => SORT_ASC,],
						'desc' => ['nombre_dia' => SORT_DESC,],
					],
					'modo_deteccion' => [
						'asc' => ['modo_deteccion' => SORT_ASC,],
						'desc' => ['modo_deteccion' => SORT_DESC,],
					],
					'prioridad' => [
						'asc' => ['prioridad' => SORT_ASC,],
						'desc' => ['prioridad' => SORT_DESC,],
					],
					'subproceso' => [
						'asc' => ['subproceso' => SORT_ASC,],
						'desc' => ['subproceso' => SORT_DESC,],
					],
					'posible_responsable_daño' => [
						'asc' => ['posible_responsable_daño' => SORT_ASC,],
						'desc' => ['posible_responsable_daño' => SORT_DESC,],
					],
					'empleado' => [
						'asc' => ['empleado' => SORT_ASC,],
						'desc' => ['empleado' => SORT_DESC,],
					],
					'tiempo_caracterizacion' => [
						'asc' => ['tiempo_caracterizacion' => SORT_ASC,],
						'desc' => ['tiempo_caracterizacion' => SORT_DESC,],
					],
					'tiempo_cierre' => [
						'asc' => ['tiempo_cierre' => SORT_ASC,],
						'desc' => ['tiempo_cierre' => SORT_DESC,],
					],
					'tiempo_planeacion' => [
						'asc' => ['tiempo_planeacion' => SORT_ASC,],
						'desc' => ['tiempo_planeacion' => SORT_DESC,],
					],
					'observacion' => [
						'asc' => ['observacion' => SORT_ASC,],
						'desc' => ['observacion' => SORT_DESC,],
					],
					'estado' => [
						'asc' => ['estado' => SORT_ASC,],
						'desc' => ['estado' => SORT_DESC,],
					],
					'frecuencia' => [
						'asc' => ['frecuencia' => SORT_ASC,],
						'desc' => ['frecuencia' => SORT_DESC,],
					],
					'agrupacion_tarea' => [
						'asc' => ['agrupacion_tarea' => SORT_ASC,],
						'desc' => ['agrupacion_tarea' => SORT_DESC,],
					],
					'tipo_politica' => [
						'asc' => ['tipo_politica' => SORT_ASC,],
						'desc' => ['tipo_politica' => SORT_DESC,],
					],
					'politica' => [
						'asc' => ['politica' => SORT_ASC,],
						'desc' => ['politica' => SORT_DESC,],
					],
					'zona_maquina' => [
						'asc' => ['zona_maquina' => SORT_ASC,],
						'desc' => ['zona_maquina' => SORT_DESC,],
					],
					'valor_variable' => [
						'asc' => ['valor_variable' => SORT_ASC,],
						'desc' => ['valor_variable' => SORT_DESC,],
					],
					'nro_revision' => [
						'asc' => ['nro_revision' => SORT_ASC,],
						'desc' => ['nro_revision' => SORT_DESC,],
					],
					'novedad' => [
						'asc' => ['novedad' => SORT_ASC,],
						'desc' => ['novedad' => SORT_DESC,],
					],
					'nro_novedad' => [
						'asc' => ['nro_novedad' => SORT_ASC,],
						'desc' => ['nro_novedad' => SORT_DESC,],
					],
					'empleado_reporta_novedad' => [
						'asc' => ['empleado_reporta_novedad' => SORT_ASC,],
						'desc' => ['empleado_reporta_novedad' => SORT_DESC,],
					],
					'observacion_novedad' => [
						'asc' => ['observacion_novedad' => SORT_ASC,],
						'desc' => ['observacion_novedad' => SORT_DESC,],
					],
					'motivo_causa_parada' => [
						'asc' => ['motivo_causa_parada' => SORT_ASC,],
						'desc' => ['motivo_causa_parada' => SORT_DESC,],
					],
					'solicitud_infomante' => [
						'asc' => ['solicitud_infomante' => SORT_ASC,],
						'desc' => ['solicitud_infomante' => SORT_DESC,],
					],
					'id_estructura_arbol' => [
						'asc' => ['id_estructura_arbol' => SORT_ASC,],
						'desc' => ['id_estructura_arbol' => SORT_DESC,],
					],
					'responsable' => [
						'asc' => ['responsable' => SORT_ASC,],
						'desc' => ['responsable' => SORT_DESC,],
					],
					'duracion' => [
						'asc' => ['duracion' => SORT_ASC,],
						'desc' => ['duracion' => SORT_DESC,],
					],
					'usuario_creador' => [
						'asc' => ['usuario_creador' => SORT_ASC,],
						'desc' => ['usuario_creador' => SORT_DESC,],
					],
					'id_tarea_solicitada' => [
						'asc' => ['id_tarea_solicitada' => SORT_ASC,],
						'desc' => ['id_tarea_solicitada' => SORT_DESC,],
					],
					'fecha_solicitud_novedad' => [
						'asc' => ['fecha_solicitud_novedad' => SORT_ASC,],
						'desc' => ['fecha_solicitud_novedad' => SORT_DESC,],
					],
					'estado_operatividad' => [
						'asc' => ['estado_operatividad' => SORT_ASC,],
						'desc' => ['estado_operatividad' => SORT_DESC,],
					],
				],
			],
		]);


		$this->load($params);

		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

        // grid filtering conditions
        $query->andFilterWhere([
            'tar.id_tarea' => $this->id_tarea,
            'tar.id_solicitud_trabajo' => $this->id_solicitud_trabajo,
            // 'fecha_creacion' => $this->fecha_creacion,
            // 'fecha_inicio' => $this->fecha_inicio,
            // 'fecha_final' => $this->fecha_final,
            'EXTRACT(month FROM tar.fecha_inicio)' => $this->mes_fecha_inicio,
            'EXTRACT(day FROM tar.fecha_inicio)' => $this->dia_fecha_inicio,
			'tar.valor_var_actual' => $this->valor_variable,
			'tar.id_alistamiento' => $this->nro_novedad,
			'alis.nro_revision' => $this->nro_revision,
			'sol_tra.id_solicitud_infomante' => $this->solicitud_infomante,
			'tar.duracion_parte' => $this->duracion,
			'tar.id_tarea' => $this->id_tarea_solicitada,
        ]);

		$query->andFilterWhere(['like', 'act.codigo', trim($this->codigo)]);
		$query->andFilterWhere(['like', 'par.nombre', trim($this->parte)]);
		$query->andFilterWhere(['like', 'act.nombre', trim($this->activo)]);
		$query->andFilterWhere(['like', "CONCAT(upper(acc.nombre),' ',UPPER((CASE WHEN par.nombre IS NOT NULL THEN par.nombre ELSE com.nombre END)))", trim($this->tarea)]);
		$query->andFilterWhere(['like', 'tar.fecha_inicio', trim($this->fecha_inicio)]);
		$query->andFilterWhere(['like', 'tar.fecha_fin', trim($this->fecha_requerida)]);
		$query->andFilterWhere(['like', 'CAST(alis.fecha_reporte AS date)', trim($this->fecha_solicitud_novedad)]);
		$query->andFilterWhere(['like', "(ELT(WEEKDAY(tar.fecha_inicio) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'))", trim($this->nombre_dia)]);
		$query->andFilterWhere(['like', 'mod_det.nombre', trim($this->modo_deteccion)]);
		$query->andFilterWhere(['like', 'pri.nombre', trim($this->prioridad)]);
		$query->andFilterWhere(['like', 'sub.nombre', trim($this->subproceso)]);
		$query->andFilterWhere(['like', 'zon.nombre', trim($this->zona_maquina)]);
		$query->andFilterWhere(['like', 'partmarc.referencia_alterna', trim($this->codigo_extension)]);	

		if(trim($this->posible_responsable_daño)){
			// $query->andFilterWhere(['like', "CONCAT(emp.nombre,' ',emp.apellido)", trim($this->posible_responsable_daño)]);
			$emp = Empleado::find()
				->select('id_empleado')
				->where("(CONCAT(nombre,' ',apellido) LIKE '%".trim($this->posible_responsable_daño)."%')")
			->one();
			$query->andFilterWhere(['=', "emp.id_empleado", $emp->id_empleado]);
		}

		if(trim($this->empleado)){
			// $query->andFilterWhere(['like', "CONCAT(tec.nombre,' ',tec.apellido)", trim($this->empleado)]);
			$tec = Empleado::find()
				->select('id_empleado')
				->where("(CONCAT(nombre,' ',apellido) LIKE '%".trim($this->empleado)."%')")
			->one();
			$query->andFilterWhere(['=', "tec.id_empleado", $tec->id_empleado]);
		}

		$query->andFilterWhere(['like', "CONCAT(
				  (CASE WHEN (tie.dias * 24 + tie.horas) < 9 THEN CONCAT('0',tie.dias * 24 + tie.horas) ELSE tie.dias * 24 + tie.horas END)
				  ,':',
				  (CASE WHEN tie.minutos < 9 THEN CONCAT('0',tie.minutos) ELSE tie.minutos END)
				)", trim($this->tiempo_caracterizacion)]);
		$query->andFilterWhere(['like', 'tar.observacion', trim($this->observacion)]);
		$query->andFilterWhere(['like', 'est.nombre', trim($this->estado)]);
		$query->andFilterWhere(['like', "CONCAT(fre.nombre, '(',fre.valor,')')", trim($this->frecuencia)]);
		$query->andFilterWhere(['like', "agrupador_tareas.nombre", trim($this->agrupacion_tarea)]);
		$query->andFilterWhere(['like', "(select nombre from politica where id_politica = tar_pol.id_politica)", trim($this->politica)]);
		$query->andFilterWhere(['like', "alis.novedad", trim($this->novedad)]);
		$query->andFilterWhere(['like', "CONCAT(rep_nov.nombre,' ',rep_nov.apellido)", trim($this->empleado_reporta_novedad)]);
		$query->andFilterWhere(['like', "TRIM(alis.instruccion_recibida)", trim($this->observacion_novedad)]);
		$query->andFilterWhere(['like', "cau_par_tar.nombre", trim($this->motivo_causa_parada)]);
		$query->andFilterWhere(['like', "CONCAT(resp.nombre,' ',resp.apellido)", trim($this->responsable)]);
		$query->andFilterWhere(['like', "CONCAT(TRIM(emp_cre.nombre),' ',TRIM(emp_cre.apellido))", trim($this->usuario_creador)]);



		return $dataProvider;
	}		
}
