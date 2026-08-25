<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Alistamiento;
use yii\db\Query;
use yii\db\Expression;
/**
 * AlistamientoSearch represents the model behind the search form of `app\models\Alistamiento`.
 */
class AlistamientoSearch extends Alistamiento
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alistamiento', 'activate', 'id_activo', 'id_pregunta', 'nro_revision'], 'integer'],
            [['fecha_reporte', 'novedad', 'instruccion_recibida', 'fecha_reparacion', 'fecha_creacion', 'codigo', 'placa'], 'safe'],
            [['Kilometraje', 'combustible'], 'number'],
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
		$cond = "alistamiento.id_activo IN (
			-- Asignados a empleado logeado
			select id_activo from empleado_activo 
			where id_empleado = ".Yii::$app->user->identity->empleado_id." and activate = 1
			UNION ALL
            -- Todos si el perfil tiene asignado el permiso de ver todas las revisiones
            select id_activo from activo where activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND ".(isset($params['permisos']['12'])?'1=1':'1=0')."
		)";

        $query = Alistamiento::find()
            ->innerJoin('activo', 'activo.id_activo = alistamiento.id_activo')
            ->where($cond)
			->andWhere(['alistamiento.tipo' => 'SYSRP'])
            ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv]);

  // 'alterno' => '(select codigo_alterno from activo where id_activo = '.$this->id_activo.')'

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['fecha_reporte'=>SORT_DESC]],
            'pagination' => [
                'pageSize' => 10,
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
            'id_alistamiento' => $this->id_alistamiento,
            // 'fecha_reporte' => $this->fecha_reporte,
            'cast(fecha_reporte as date)' => $this->fecha_reporte,
            'Kilometraje' => $this->Kilometraje,
            'combustible' => $this->combustible,
            'fecha_reparacion' => $this->fecha_reparacion,
            'usuario_id' => $this->usuario_id,
            'cast(alistamiento.fecha_creacion as date)' => $this->fecha_creacion,
            // 'activate' => $this->activate,
            'alistamiento.activate' => 1,
            'id_activo' => $this->id_activo,
            'id_pregunta' => $this->id_pregunta,
            'nro_revision' => $this->nro_revision,
        ]);

        $query->andFilterWhere(['like', 'novedad', $this->novedad])
            ->andFilterWhere(['like', 'instruccion_recibida', $this->instruccion_recibida])
            ->andFilterWhere(['like', 'alistamiento.codigo', $this->codigo])
            ->andFilterWhere(['like', 'alistamiento.placa', $this->placa]);

        return $dataProvider;
    }

    // Se exporta la revision a PDF
    public function QueryAlistamiento($nro_revision=null, $fuente=null, $id_activo=null, $id_area, $filtros=null, $tipo=null){	
		if($nro_revision == 'null')$nro_revision = null;

		$sin_novedad = '';
		if(isset($fuente) && $fuente=='manto'){
			// $sin_novedad = " /*AND ali.tipo IS NULL*/ AND trim(ali.novedad) <> 'Revision Sin Novedad.' AND trim(ali.novedad) <> 'ninguna' AND (ali.descartada <> 1 or ali.descartada IS NULL)";
			$sin_novedad = " AND trim(upper(ali.novedad)) NOT IN ('REVISION SIN NOVEDAD.','REVISIÓN SIN NOVEDAD') AND trim(ali.novedad) <> 'ninguna'";
		}

		if(isset($fuente) && $fuente=='descartadas'){
			$sin_novedad = "AND ali.descartada = 1";
		}

		$cond_activo = '';
		if($id_activo){
			$cond_activo = ' AND act.id_activo = '.$id_activo;
		}

		// echo "<pre>";print_r($filtros);die;
		$temporary = "
			DROP TABLE IF EXISTS temp_ids;
			CREATE TEMPORARY TABLE temp_ids
/*
			SELECT id_alistamiento FROM alistamiento WHERE id_area = $id_area
			except
			select id_alistamiento from tarea 
			inner join tarea_politica on tarea.id_tarea_politica = tarea_politica.id_tarea_politica and tarea_politica.activate = 1
			inner join tarea_teorica ON tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica and id_clasificacion= $id_area
			where id_alistamiento is not null
			except
			SELECT id_alistamiento FROM alistamiento WHERE id_area = $id_area AND solucionada = 1;
*/
			SELECT a.id_alistamiento 
			FROM alistamiento a
			LEFT JOIN tarea t ON a.id_alistamiento = t.id_alistamiento
			LEFT JOIN tarea_politica tp ON t.id_tarea_politica = tp.id_tarea_politica 
			LEFT JOIN tarea_teorica tt ON tp.id_tarea_teorica = tt.id_tarea_teorica 
			WHERE a.id_area = $id_area 
			AND (a.solucionada !=1 OR a.solucionada is null)
			AND (t.id_alistamiento IS NULL 
				 OR tp.activate != 1 
				 OR tt.id_clasificacion != $id_area)
		";
		$condicion_buscador = '';
		if($filtros){
			if($filtros['fecha_inicio'] && !$filtros['fecha_final']){
				$condicion_buscador.= " AND CAST(ali.fecha_reporte AS date) = '".$filtros['fecha_inicio']."'";
			}
			
			if(!$filtros['fecha_inicio'] && $filtros['fecha_final']){
				$condicion_buscador.= " AND CAST(ali.fecha_reporte AS date) = '".$filtros['fecha_final']."'";
			}

			if($filtros['fecha_inicio'] && $filtros['fecha_final']){
				$condicion_buscador.= " AND CAST(ali.fecha_reporte AS date) between '".$filtros['fecha_inicio']."' AND '".$filtros['fecha_final']."'";
			}

			if($filtros['id_alistamiento']){
				$condicion_buscador.= " AND ali.id_alistamiento = ".$filtros['id_alistamiento'];
			}

			if($filtros['id_sistema_operaciones']){
				$condicion_buscador.= " AND ali.id_sistema_operaciones = ".$filtros['id_sistema_operaciones'];
			}

			if($filtros['id_estado'][0]){
				$condicion_estado_sin = '';$condicion_estado_sol = '';$condicion_estado_des = '';$condicion_estado_ges = '';
				foreach($filtros['id_estado'] AS $estado){
					SWITCH($estado){
						CASE 'Sin gestionar':
							Yii::$app->db->createCommand($temporary)->execute();
							$condicion_estado_sin = '
								ali.id_alistamiento IN (SELECT id_alistamiento FROM temp_ids) 
								AND (ali.descartada <> 1 or ali.descartada IS NULL)
								AND (ali.solucionada <> 1 or ali.solucionada IS NULL)
							';
							BREAK;
						CASE 'Gestionadas':
							// $condicion_estado_ges = 'orden_trabajo.ids_ordenes_trabajo IS NOT NULL';
							$condicion_estado_ges = 'orden_trabajo.id_alistamiento IS NOT NULL';
							BREAK;
						CASE 'Solucionadas':
							$condicion_estado_sol = 'ali.solucionada = 1';
							BREAK;
						CASE 'Descartadas':
							$condicion_estado_des = "ali.descartada = 1";
							BREAK;
					}
				}
				$cond = ($condicion_estado_sin?$condicion_estado_sin.' OR ':'').($condicion_estado_ges?$condicion_estado_ges.' OR ':'').($condicion_estado_sol?$condicion_estado_sol.' OR ':'').$condicion_estado_des;
				$condicion_buscador.= ' AND ('.trim($cond,' OR ').')';
			}else{
				Yii::$app->db->createCommand($temporary)->execute();
				// $condicion_buscador.= ' AND (ali.id_alistamiento IN (SELECT id_alistamiento FROM temp_ids) OR  OR ali.solucionada = 1 OR ali.descartada = 1)';
				$condicion_estado_sin = '
					ali.id_alistamiento IN (SELECT id_alistamiento FROM temp_ids) 
					AND (ali.descartada <> 1 or ali.descartada IS NULL)
					AND (ali.solucionada <> 1 or ali.solucionada IS NULL)
				';
				// $condicion_estado_ges = 'orden_trabajo.ids_ordenes_trabajo IS NOT NULL';
				$condicion_estado_ges = 'orden_trabajo.id_alistamiento IS NOT NULL';
				$condicion_estado_sol = 'ali.solucionada = 1';
				$condicion_estado_des = "ali.descartada = 1";
				$cond = ($condicion_estado_sin?$condicion_estado_sin.' OR ':'').($condicion_estado_ges?$condicion_estado_ges.' OR ':'').($condicion_estado_sol?$condicion_estado_sol.' OR ':'').$condicion_estado_des;
				$condicion_buscador.= ' AND ('.trim($cond,' OR ').')';
			}

			if($filtros['id_activo']){
				$condicion_buscador.= " AND ali.id_activo = ".$filtros['id_activo'];
			}

			if($filtros['id_subproceso']){
				$condicion_buscador.= " AND subproceso.id_subproceso = ".$filtros['id_subproceso'];
			}

			if($filtros['id_modo_deteccion']){
				$condicion_buscador.= " AND mo_de.id_modo_deteccion = ".$filtros['id_modo_deteccion'];
			}

			if($filtros['id_solucion_novedad']){
				$condicion_buscador.= " AND ali.id_solucion_novedad = ".$filtros['id_solucion_novedad'];
			}

			if($filtros['id_lugar_operacion']){
				$condicion_buscador.= " AND ali.id_lugar_operacion = ".$filtros['id_lugar_operacion'];
			}
		}
		// die('1=1 '.$sin_novedad.$condicion_buscador);

        $query = (new Query())
            ->select([
                'nro_revision' => 'nro_revision',
				'nro_novedad' => 'ali.id_alistamiento',
				'id_alistamiento' => 'ali.id_alistamiento',
                'fecha_creacion' => 'ali.fecha_creacion',
                'fecha_reporte' => 'cast(ali.fecha_reporte as date)',
				'hora_reporte' => 'cast(ali.fecha_reporte as time)',
                'id_activo' => 'ali.id_activo',
                'codigo_activo' => 'UPPER(ali.codigo)',
                'placa' => 'UPPER(ali.placa)',
				'variable_control' => 'var_con.nombre',
                'valor_variable' => 'ali.valor_variable',
                'Kilometraje' => 'ali.Kilometraje',
                'combustible' => 'ali.combustible',
                // 'novedad' => "CONCAT(CASE WHEN campo.label IS NULL THEN '' ELSE campo.label END,' ',ali.novedad)",
                'novedad' => "ali.novedad",
                'observaciones' => "(CASE WHEN ali.instruccion_recibida = 'NULL' THEN '' ELSE ali.instruccion_recibida END)",
                'observaciones_revision' => "(CASE WHEN ali.observaciones = 'NULL' THEN '' ELSE ali.observaciones END)",
                'id_pregunta' => 'id_pregunta',
                'empleado_reporta' => "UPPER(CONCAT(emp.nombre,' ',emp.apellido))",
                'empleado_operador' => "UPPER(CONCAT(oper.nombre,' ',oper.apellido))",
				'fuente' => "(
					CASE
						WHEN ali.tipo = 'SYSIS' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSIS']."' 
						WHEN ali.tipo = 'SYSRP' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSRP']."'
						WHEN ali.tipo = 'SYSSN' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSSN']."'
					END
				)",
				'modo_deteccion' => 'mo_de.nombre',
				'id_modo_deteccion' => 'mo_de.id_modo_deteccion',
                'descartada' => 'ali.descartada',
                'motivo_descarte' => 'ali.motivo_descarte',
				'notas_descarte' => 'ali.notas_descarte',
				'usuario_descarta' => "UPPER(CONCAT(TRIM(emp_desc.nombre),' ',TRIM(emp_desc.apellido)))",				
				'lugar_operacion' => 'lu_op.nombre',
				'ids_ordenes_trabajo' => "orden_trabajo.ids_ordenes_trabajo",
				'id_subproceso' => 'subproceso.id_subproceso',
				'subproceso' => 'subproceso.nombre',
				'id_empleado_atiende_novedad' => 'ali.id_empleado_atiende_novedad',
				'empleado_atiende_novedad' => "CONCAT(emp_atiende.nombre,' ',emp_atiende.apellido)",
				'id_solucion_novedad' => 'ali.id_solucion_novedad',
				'solucionada' => 'ali.solucionada',
				'solucion_novedad' => 'TRIM(solucion_novedad.nombre)',
				'id_sistema_gestor' => 'id_sistema_operaciones',
				'id_causa_devolucion_patio' => 'id_causa_devolucion_patio',
				'tipo' => 'ali.tipo',
				'firma_empleado_reporta' => 'emp.firma',
				'estado_novedad' => "(
					CASE
					  WHEN `ali`.`solucionada` IS NOT NULL THEN 'solucionada'
					  WHEN `ali`.`descartada` IS NOT NULL THEN 'descartada'
					  -- WHEN `orden_trabajo`.`ids_ordenes_trabajo` IS NOT NULL THEN 'gestionada'
					  WHEN `orden_trabajo`.`id_alistamiento` IS NOT NULL THEN 'gestionada'
					  ELSE 'sin gestionar'
					END
				)",
				"codigo_verificacion" => "
					CASE 
						WHEN SUBSTRING(condiciones_revision_app, 1, 4) = 'KEY=' THEN
							SUBSTRING_INDEX(SUBSTRING(condiciones_revision_app, 5), ';', 1)
						ELSE '' 
					END
				",
				"ubicacionApp" => 'ubicacion_app'
            ])
            ->from('alistamiento AS ali')
            // ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_descartar.$sin_novedad.$cond_activo)
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_activo)
            ->join('INNER JOIN', 'usuario_empleado AS usu_emp', 'usu_emp.id = ali.usuario_id')
            ->join('INNER JOIN', 'variable_control AS var_con', 'var_con.id_variable_control = ali.id_variable_control')
            // ->join('LEFT JOIN', '(
                // SELECT DISTINCT cam.label, cam_opc.id_opcion FROM campo_opcion AS cam_opc
                // INNER JOIN campo AS cam ON cam.id_campo = cam_opc.id_campo AND cam_opc.id_campo IN (
                    // SELECT id_campo FROM elemento_menu_campo 
                    // WHERE id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
                // )
            // ) AS campo ON campo.id_opcion = ali.id_pregunta')
            ->join('INNER JOIN', 'empleado AS emp', 'emp.id_empleado = usu_emp.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'empleado as oper', 'oper.id_empleado = ali.id_empleado_operador')
            ->join('LEFT JOIN', 'modo_deteccion AS mo_de', 'ali.id_modo_deteccion = mo_de.id_modo_deteccion')
            ->join('LEFT JOIN', 'lugar_operacion AS lu_op', 'ali.id_lugar_operacion = lu_op.id_lugar_operacion')
			->join('LEFT JOIN', 'usuario_empleado AS usu_emp_desc', 'usu_emp_desc.id = ali.usuario_descarta')
			->join('LEFT JOIN', 'empleado AS emp_desc', 'emp_desc.id_empleado = usu_emp_desc.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'solucion_novedad', 'ali.id_solucion_novedad = solucion_novedad.id_solucion_novedad')
			->join('LEFT JOIN', 'subproceso', 'ali.id_subproceso = subproceso.id_subproceso')
			->join('LEFT JOIN', 'empleado AS emp_atiende', 'emp_atiende.id_empleado = ali.id_empleado_atiende_novedad')
			->join('LEFT JOIN', '(
				SELECT tarea.id_alistamiento, GROUP_CONCAT(tarea.id_orden_trabajo) AS ids_ordenes_trabajo
				FROM tarea 
				WHERE tarea.activate = 1
				GROUP BY tarea.id_alistamiento
			) AS orden_trabajo ON orden_trabajo.id_alistamiento = ali.id_alistamiento')
			->where('1=1 '.$sin_novedad.$condicion_buscador)
            ->andWhere(['not', ['ali.activate' => 0]])
			->andFilterWhere(['=', 'ali.id_area', $id_area])
            ->andFilterWhere(['=', 'ali.nro_revision', $nro_revision])
            ->andFilterWhere(['=', 'ali.tipo', $tipo])
            ->orderBy('ali.nro_revision desc');
		$array_data = [];
		foreach($query->all() AS $key => $data){
			foreach($data AS $key1 => $data1){
				if($key1 == 'fuente'){
					$fuente = $data1;
				}
				
				if($key1 == 'modo_deteccion' && (empty($data1) or !isset($data1))){
					$data1 = $fuente;	
				}
	
				$array_data[$key][$key1] = $data1;
			}
		}
        return $array_data;
    }

    // Se consulta las novedades que no se encuentran asociadas a las ot cerradas
    public function QueryAlistamientoActivos($fuente=null, $id_activo = null){
        $sin_novedad = '';
        if(isset($fuente) && $fuente=='manto'){
            $sin_novedad = " AND trim(upper(ali.novedad)) NOT IN ('REVISION SIN NOVEDAD.','REVISIÓN SIN NOVEDAD') AND trim(ali.novedad) <> 'ninguna' AND (ali.descartada <> 1 or ali.descartada IS NULL)";
        }

		$cond_activo = '';
		if($id_activo){
			$cond_activo = 'AND act.id_activo = '.$id_activo;
		}

        $query = (new Query())
            ->select([
  				'id_alistamiento' => 'ali.id_alistamiento',
                'novedad' => "CONCAT(CASE WHEN campo.label IS NULL THEN '' ELSE campo.label END,' ',ali.novedad)",
            ])
            ->from('alistamiento AS ali')
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_descartar.$sin_novedad.$cond_activo)
            ->join('LEFT JOIN', '(
                SELECT DISTINCT cam.label, cam_opc.id_opcion FROM campo_opcion AS cam_opc
                INNER JOIN campo AS cam ON cam.id_campo = cam_opc.id_campo AND cam_opc.id_campo IN (
                    SELECT id_campo FROM elemento_menu_campo 
                    WHERE id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
                )
            ) AS campo ON campo.id_opcion = ali.id_pregunta')
			->where('`ali`.`id_alistamiento` NOT IN (
				  SELECT tar.id_alistamiento FROM tarea AS tar
				  INNER JOIN tarea_estado AS tar_est ON tar_est.id_tarea = tar.id_tarea
					AND tar_est.activate = 1
					AND tar_est.id_estado IN ('.Yii::$app->params['estado_cierre'].','. Yii::$app->params['estado_anulada'].')
				  WHERE tar.id_alistamiento IS NOT NULL AND tar.activate = 1
				  AND tar.id_activo = '.$id_activo.')')
            ->andWhere(['not', ['ali.activate' => 0]]);
		$array_data = [];
		foreach($query->all() AS $key => $data){
			foreach($data AS $key1 => $data1){
				if($key1 == 'fuente'){
					$fuente = $data1;
				}

				$array_data[$key][$key1] = $data1;
			}
		}
        return $array_data;
    }

	// Se consulta nube de novedades
    public function QueryAlistamientoAll($id_area){
        $query = (new Query())
			->distinct()
            ->select([
                'nro_revision' => 'nro_revision',
				'nro_novedad' => 'ali.id_alistamiento',
				'id_alistamiento' => 'ali.id_alistamiento',
                'fecha_creacion' => 'ali.fecha_creacion',
                'fecha_reporte' => 'cast(ali.fecha_reporte as date)',
				'hora_reporte' => 'cast(ali.fecha_reporte as time)',
                'id_activo' => 'ali.id_activo',
                'codigo_activo' => 'UPPER(ali.codigo)',
                'placa' => 'UPPER(ali.placa)',
				'variable_control' => 'var_con.nombre',
                'valor_variable' => 'ali.valor_variable',
                'Kilometraje' => 'ali.Kilometraje',
                'combustible' => 'ali.combustible',
                'novedad' => "CONCAT(CASE WHEN campo.label IS NULL THEN '' ELSE campo.label END,' ',ali.novedad)",
                'observaciones' => "(CASE WHEN ali.instruccion_recibida = 'NULL' THEN '' ELSE ali.instruccion_recibida END)",
                'id_pregunta' => 'id_pregunta',
                'empleado_reporta' => "UPPER(CONCAT(emp.nombre,' ',emp.apellido))",
				'fuente' => "(
					CASE 
						WHEN ali.tipo = 'SYSIS' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSIS']."' 
						WHEN ali.tipo = 'SYSRP' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSRP']."'
						WHEN ali.tipo = 'SYSSN' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSSN']."'
					END
				)",
				'modo_deteccion' => 'mo_de.nombre',
				'id_modo_deteccion' => 'mo_de.id_modo_deteccion',
                'motivo_descarte' => 'ali.motivo_descarte',
				'notas_descarte' => 'ali.notas_descarte',
				'usuario_descarta' => "UPPER(CONCAT(TRIM(emp_desc.nombre),' ',TRIM(emp_desc.apellido)))",				
				'lugar_operacion' => 'lu_op.nombre',
				'ids_ordenes_trabajo' => "orden_trabajo.ids_ordenes_trabajo",
				'estado_reporte' => "(
					CASE 
						WHEN orden_trabajo.ids_ordenes_trabajo IS NOT NULL THEN 'GESTIONADA'
						WHEN ali.usuario_descarta IS NOT NULL THEN 'DESCARTADA'
						ELSE 'PENDIENTE'
					END
				)"
            ])
            ->from('alistamiento AS ali')
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$sin_novedad)
            ->join('INNER JOIN', 'usuario_empleado AS usu_emp', 'usu_emp.id = ali.usuario_id')
            ->join('INNER JOIN', 'variable_control AS var_con', 'var_con.id_variable_control = ali.id_variable_control')
            ->join('LEFT JOIN', '(
                SELECT DISTINCT cam.label, cam_opc.id_opcion FROM campo_opcion AS cam_opc
                INNER JOIN campo AS cam ON cam.id_campo = cam_opc.id_campo AND cam_opc.id_campo IN (
                    SELECT DISTINCT id_campo FROM elemento_menu_campo 
                    WHERE id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
                )
            ) AS campo ON campo.id_opcion = ali.id_pregunta')
            ->join('INNER JOIN', 'empleado AS emp', 'emp.id_empleado = usu_emp.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->join('LEFT JOIN', 'modo_deteccion AS mo_de', 'ali.id_modo_deteccion = mo_de.id_modo_deteccion')
            ->join('LEFT JOIN', 'lugar_operacion AS lu_op', 'ali.id_lugar_operacion = lu_op.id_lugar_operacion')
			->join('LEFT JOIN', 'usuario_empleado AS usu_emp_desc', 'usu_emp_desc.id = ali.usuario_descarta')
			->join('LEFT JOIN', 'empleado AS emp_desc', 'emp_desc.id_empleado = usu_emp_desc.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', '(
				SELECT tarea.id_alistamiento, GROUP_CONCAT(tarea.id_orden_trabajo) AS ids_ordenes_trabajo
				FROM tarea 
				WHERE tarea.activate = 1
				GROUP BY tarea.id_alistamiento
			) AS orden_trabajo ON orden_trabajo.id_alistamiento = ali.id_alistamiento')
			->Where("trim(upper(ali.novedad)) NOT IN( 'REVISION SIN NOVEDAD.','REVISIÓN SIN NOVEDAD') AND trim(ali.novedad) <> 'ninguna' AND ali.id_area = ".$id_area)
            ->andWhere(['not', ['ali.activate' => 0]])
            ->orderBy('ali.nro_revision desc');
		$array_data = [];
		foreach($query->all() AS $key => $data){
			foreach($data AS $key1 => $data1){
				if($key1 == 'fuente'){
					$fuente = $data1;
				}

				if($key1 == 'modo_deteccion' && (empty($data1) or !isset($data1))){
					$data1 = $fuente;	
				}

				$array_data[$key][$key1] = $data1;
				
				// $array_data[$key]['orden_trabajo'] = 'ooooooooo';
			}
		}
		// echo "<pre>";print_r($array_data);die;
        return $array_data;
    }

    public function QueryAuditoria($id_revision){
		$query = (new Query())
		->select([
			'fecha_auditoria' => 'alistamiento_auditoria.fecha_creacion',
			'auditoria' => 'alistamiento_auditoria.auditoria',
			'empleado' => "CONCAT(TRIM(empleado.nombre),' ',TRIM(empleado.apellido))",
			'firma' => 'empleado.firma'
		])
		->from('alistamiento_auditoria')
		->join('INNER JOIN', 'usuario_empleado', 'usuario_empleado.id = alistamiento_auditoria.usuario_id')
		->join('INNER JOIN', 'empleado', 'empleado.id_empleado = usuario_empleado.id_empleado')
		->WHERE('nro_revision=:nro_revision AND alistamiento_auditoria.activate=:activate', [':nro_revision'=> Yii::$app->request->post('id_revision'),':activate'=>1]);
		$array_auditorias = [];
		foreach($query->all() AS $key => $data){
			$array_auditorias[] = [
				'fecha_auditoria' => $data['fecha_auditoria'],
				'auditoria' => $data['auditoria'],
				'empleado' => $data['empleado'],
				'firma' => $data['firma'],
			];
		}
		// echo"<pre>-->";print_r($array_auditorias);die;
		return $array_auditorias;
	}

    // Se exporta la revision a PDF
    public function QueryInspeccionPeriodica($nro_revision=null, $id_tipo_alistamiento = null, $tipo, $id_activo=null, $id_area, $filtros=null){
		if($nro_revision == 'null')$nro_revision = null;

		$sin_novedad = '';
		if(isset($fuente) && $fuente=='manto'){
			// $sin_novedad = " /*AND ali.tipo IS NULL*/ AND trim(ali.novedad) <> 'Revision Sin Novedad.' AND trim(ali.novedad) <> 'ninguna' AND (ali.descartada <> 1 or ali.descartada IS NULL)";
			$sin_novedad = " AND trim(upper(ali.novedad)) NOT IN ('REVISION SIN NOVEDAD.','REVISIÓN SIN NOVEDAD') AND trim(ali.novedad) <> 'ninguna'";
		}

		if(isset($fuente) && $fuente=='descartadas'){
			$sin_novedad = "AND ali.descartada = 1";
		}

		$cond_activo = '';
		if($id_activo){
			$cond_activo = ' AND act.id_activo = '.$id_activo;
		}

		// echo "<pre>";print_r($filtros);die;
		$temporary = "
			DROP TABLE IF EXISTS temp_ids;
			CREATE TEMPORARY TABLE temp_ids
			SELECT a.id_alistamiento 
			FROM alistamiento a
			LEFT JOIN tarea t ON a.id_alistamiento = t.id_alistamiento
			LEFT JOIN tarea_politica tp ON t.id_tarea_politica = tp.id_tarea_politica 
			LEFT JOIN tarea_teorica tt ON tp.id_tarea_teorica = tt.id_tarea_teorica 
			WHERE a.id_area = $id_area 
			AND (a.solucionada !=1 OR a.solucionada is null)
			AND (t.id_alistamiento IS NULL 
				 OR tp.activate != 1 
				 OR tt.id_clasificacion != 2)

		";
		$condicion_buscador = '';
		if($filtros){
			$condicion_buscador = " AND CAST(ali.fecha_reporte AS date) between '".$filtros['fecha_inicio']."' AND '".$filtros['fecha_final']."'";

			if($filtros['id_alistamiento']){
				$condicion_buscador.= " AND ali.id_alistamiento = ".$filtros['id_alistamiento'];
			}

			if($filtros['id_sistema_operaciones']){
				$condicion_buscador.= " AND ali.id_sistema_operaciones = ".$filtros['id_sistema_operaciones'];
			}

			if($filtros['id_estado'][0]){
				$condicion_estado_sin = '';$condicion_estado_sol = '';$condicion_estado_des = '';$condicion_estado_ges = '';
				foreach($filtros['id_estado'] AS $estado){
					SWITCH($estado){
						CASE 'Sin gestionar':
							Yii::$app->db->createCommand($temporary)->execute();
							$condicion_estado_sin = '
								ali.id_alistamiento IN (SELECT id_alistamiento FROM temp_ids) 
								AND (ali.descartada <> 1 or ali.descartada IS NULL)
								AND (ali.solucionada <> 1 or ali.solucionada IS NULL)
							';
							BREAK;
						CASE 'Gestionadas':
							$condicion_estado_ges = 'orden_trabajo.ids_ordenes_trabajo IS NOT NULL';
							BREAK;
						CASE 'Solucionadas':
							$condicion_estado_sol = 'ali.solucionada = 1';
							BREAK;
						CASE 'Descartadas':
							$condicion_estado_des = "ali.descartada = 1";
							BREAK;
					}
				}
				$cond = ($condicion_estado_sin?$condicion_estado_sin.' OR ':'').($condicion_estado_ges?$condicion_estado_ges.' OR ':'').($condicion_estado_sol?$condicion_estado_sol.' OR ':'').$condicion_estado_des;
				$condicion_buscador.= ' AND ('.trim($cond,' OR ').')';
			}else{
				Yii::$app->db->createCommand($temporary)->execute();
				$condicion_buscador.= ' AND (ali.id_alistamiento IN (SELECT id_alistamiento FROM temp_ids) OR ali.solucionada = 1 OR ali.descartada = 1)';
			}

			if($filtros['id_activo']){
				$condicion_buscador.= " AND ali.id_activo = ".$filtros['id_activo'];
			}

			if($filtros['id_subproceso']){
				$condicion_buscador.= " AND subproceso.id_subproceso = ".$filtros['id_subproceso'];
			}

			if($filtros['id_modo_deteccion']){
				$condicion_buscador.= " AND mo_de.id_modo_deteccion = ".$filtros['id_modo_deteccion'];
			}

			if($filtros['id_solucion_novedad']){
				$condicion_buscador.= " AND ali.id_solucion_novedad = ".$filtros['id_solucion_novedad'];
			}

			if($filtros['id_lugar_operacion']){
				$condicion_buscador.= " AND ali.id_lugar_operacion = ".$filtros['id_lugar_operacion'];
			}
		}
		// die('1=1 '.$sin_novedad.$condicion_buscador);

        $query = (new Query())
            ->select([
                'nro_revision' => 'nro_revision',
				'nro_novedad' => 'ali.id_alistamiento',
				'id_alistamiento' => 'ali.id_alistamiento',
                'fecha_creacion' => 'ali.fecha_creacion',
                'fecha_reporte' => 'cast(ali.fecha_reporte as date)',
				'hora_reporte' => 'cast(ali.fecha_reporte as time)',
                'id_activo' => 'ali.id_activo',
                'codigo_activo' => 'UPPER(ali.codigo)',
                'placa' => 'UPPER(ali.placa)',
				'variable_control' => 'var_con.nombre',
                'valor_variable' => 'ali.valor_variable',
                'Kilometraje' => 'ali.Kilometraje',
                'combustible' => 'ali.combustible',
				'empleado_operador' => "UPPER(CONCAT(TRIM(emp_oper.nombre),' ',TRIM(emp_oper.apellido)))",	
                'novedad' => "CONCAT(CASE WHEN campo.label IS NULL THEN '' ELSE campo.label END,' ',ali.novedad)",
                'observaciones' => "(CASE WHEN ali.instruccion_recibida = 'NULL' THEN '' ELSE ali.instruccion_recibida END)",
				'observaciones_revision' => "(CASE WHEN ali.observaciones = 'NULL' THEN '' ELSE ali.observaciones END)",
                'id_pregunta' => 'id_pregunta',
                'empleado_reporta' => "UPPER(CONCAT(emp.nombre,' ',emp.apellido))",
				'fuente' => "(
					CASE
						WHEN ali.tipo = 'SYSIS' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSIS']."' 
						WHEN ali.tipo = 'SYSRP' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSRP']."'
						WHEN ali.tipo = 'SYSSN' THEN '".Yii::$app->params['fuente_actualizacion_varcontrol']['SYSSN']."'
					END
				)",
				'modo_deteccion' => 'mo_de.nombre',
				'id_modo_deteccion' => 'mo_de.id_modo_deteccion',
                'descartada' => 'ali.descartada',
                'motivo_descarte' => 'ali.motivo_descarte',
				'notas_descarte' => 'ali.notas_descarte',
				'usuario_descarta' => "UPPER(CONCAT(TRIM(emp_desc.nombre),' ',TRIM(emp_desc.apellido)))",				
				'lugar_operacion' => 'lu_op.nombre',
				'ids_ordenes_trabajo' => "orden_trabajo.ids_ordenes_trabajo",
				'id_subproceso' => 'subproceso.id_subproceso',
				'subproceso' => 'subproceso.nombre',
				'id_empleado_atiende_novedad' => 'ali.id_empleado_atiende_novedad',
				'empleado_atiende_novedad' => "CONCAT(emp_atiende.nombre,' ',emp_atiende.apellido)",
				'id_solucion_novedad' => 'ali.id_solucion_novedad',
				'solucionada' => 'ali.solucionada',
				'solucion_novedad' => 'TRIM(solucion_novedad.nombre)',
				'id_sistema_gestor' => 'id_sistema_operaciones',
				'id_causa_devolucion_patio' => 'id_causa_devolucion_patio',
				'tipo' => 'ali.tipo',
				'firma_empleado_reporta' => 'emp.firma',
				'estado_novedad' => "(
					CASE
					  WHEN `ali`.`solucionada` IS NOT NULL THEN 'solucionada'
					  WHEN `ali`.`descartada` IS NOT NULL THEN 'descartada'
					  WHEN `orden_trabajo`.`ids_ordenes_trabajo` IS NOT NULL THEN 'gestionada'
					  ELSE 'sin gestionar'
					END
				)",
            ])
            ->from('alistamiento AS ali')
            // ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_descartar.$sin_novedad.$cond_activo)
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_activo)
            ->join('INNER JOIN', 'usuario_empleado AS usu_emp', 'usu_emp.id = ali.usuario_id')
            ->join('INNER JOIN', 'variable_control AS var_con', 'var_con.id_variable_control = ali.id_variable_control')
            ->join('LEFT JOIN', '(
                SELECT 
					DISTINCT cam.label, cam_opc.id_opcion 
				FROM campo_opcion AS cam_opc
				INNER JOIN tipo_alistamiento_campo ON tipo_alistamiento_campo.id_campo = cam_opc.id_campo AND tipo_alistamiento_campo.id_tipo_alistamiento = '.$id_tipo_alistamiento.'
                INNER JOIN campo AS cam ON cam.id_campo = cam_opc.id_campo AND cam_opc.id_campo IN (
                    SELECT id_campo FROM elemento_menu_campo 
                    WHERE id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
                )
            ) AS campo ON campo.id_opcion = ali.id_pregunta')
            ->join('INNER JOIN', 'empleado AS emp', 'emp.id_empleado = usu_emp.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->join('LEFT JOIN', 'modo_deteccion AS mo_de', 'ali.id_modo_deteccion = mo_de.id_modo_deteccion')
            ->join('LEFT JOIN', 'lugar_operacion AS lu_op', 'ali.id_lugar_operacion = lu_op.id_lugar_operacion')
			->join('LEFT JOIN', 'empleado AS emp_oper', 'emp_oper.id_empleado = ali.id_empleado_operador AND emp_oper.id_empresa='.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'usuario_empleado AS usu_emp_desc', 'usu_emp_desc.id = ali.usuario_descarta')
			->join('LEFT JOIN', 'empleado AS emp_desc', 'emp_desc.id_empleado = usu_emp_desc.id_empleado AND emp_desc.id_empresa='.Yii::$app->user->identity->id_empresa)
			->join('LEFT JOIN', 'solucion_novedad', 'ali.id_solucion_novedad = solucion_novedad.id_solucion_novedad')
			->join('LEFT JOIN', 'subproceso', 'ali.id_subproceso = subproceso.id_subproceso')
			->join('LEFT JOIN', 'empleado AS emp_atiende', 'emp_atiende.id_empleado = ali.id_empleado_atiende_novedad')
			->join('LEFT JOIN', '(
				SELECT tarea.id_alistamiento, GROUP_CONCAT(tarea.id_orden_trabajo) AS ids_ordenes_trabajo
				FROM tarea 
				WHERE tarea.activate = 1
				GROUP BY tarea.id_alistamiento
			) AS orden_trabajo ON orden_trabajo.id_alistamiento = ali.id_alistamiento')
			->where('1=1 '.$sin_novedad.$condicion_buscador)
            ->andWhere(['not', ['ali.activate' => 0]])
			->andFilterWhere(['=', 'ali.id_area', $id_area])
            ->andFilterWhere(['=', 'ali.nro_revision', $nro_revision])
            ->andFilterWhere(['=', 'ali.tipo', $tipo])
            ->orderBy('ali.nro_revision desc');
		$array_data = [];
		foreach($query->all() AS $key => $data){
			foreach($data AS $key1 => $data1){
				if($key1 == 'fuente'){
					$fuente = $data1;
				}
				
				if($key1 == 'modo_deteccion' && (empty($data1) or !isset($data1))){
					$data1 = $fuente;
				}
	
				$array_data[$key][$key1] = $data1;
			}
		}
        return $array_data;
    }

	// Se consulta ultimos variables de control por activos que fueron registrados en las ultimas revisiones 
    public function QueryUltimosValoresVariableControlActivo($cond, $tipo){
		$query = (new Query())
			->distinct()
			->select([
				'UPPER(alis.codigo_variable_control) AS codigo_variable_control',
				'UPPER(alis.codigo) AS codigo_activo',
				'alis1.valor_variable',
				'CAST(alis.fecha_reporte AS date) AS fecha_lectura'
			])
			->from([
				'alis' => (new Query())
					->select([
						'alistamiento.id_variable_control',
						'variable_control.codigo AS codigo_variable_control',
						'alistamiento.codigo',
						'MAX(fecha_reporte) AS fecha_reporte',
					])
					->from('alistamiento')
					->innerJoin('variable_control', 'alistamiento.id_variable_control = variable_control.id_variable_control')
					->where(['alistamiento.activate' => 1])
					->andWhere(['=', 'tipo', $tipo])
					->groupBy(['alistamiento.id_variable_control', 'variable_control.codigo', 'alistamiento.codigo'])
			])
			->innerJoin('alistamiento AS alis1', [
				'alis1.fecha_reporte' => new Expression('alis.fecha_reporte'),
				'alis1.id_variable_control' => new Expression('alis.id_variable_control'),
				'alis1.codigo' => new Expression('alis.codigo'),
			]);
		// echo "<pre>";print_r($query->all());
		return $query->all();
	}
}
