<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PlanManto;
use yii\db\Query;

/**
 * PlanMantoSearch represents the model behind the search form of `app\models\PlanManto`.
 */
class PlanMantoSearch extends PlanManto
{
	// public $id_activo;
	// public $id_plan_trabajo;
	public $codigo;
	public $fecha_inicio;
	public $variable_activo;
	// public $valor_variable;
	public $frecuencia;
	public $agrupacion_tarea;
	public $tipo_politica;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_plan_trabajo', 'valor_variable', 'usuario_id', 'activate', 'id_activo', 'id_tarea_politica'], 'integer'],
            [['fecha_inicio', 'fecha_final', 'fecha_creacion', 'f_ultima_ejecucion', 'nombre'], 'safe'],
			[['variable_activo', 'frecuencia', 'codigo', 'agrupacion_tarea', 'tipo_politica'], 'string'],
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
		// echo "<pre>";print_r($params);die;
		$cond = "plan_trabajo.activate = 1 AND activo.id_activo like '%".$params['PlanMantoSearch']['id_activo']."%'";	
		$query = (new Query())
		->SELECT([
			'id_plan_trabajo' => 'plan_trabajo.id_plan_trabajo',
			'id_activo' => 'plan_trabajo.id_activo',
			'codigo' => 'activo.codigo',
			'nombre' => "CONCAT(tarea_teorica.id_tarea_teorica,'- ',upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN CONCAT(upper(parte.nombre),' (ref. inteligente ',parte.referencia_inteligente,')') ELSE upper(complemento.nombre) END))",
			'frecuencia' => "CONCAT(frecuencia.nombre,' (',frecuencia.valor,')')",
			// 'variable_activo' => 'variable_control_activo.valor_variable',
			'variable_activo' => 'valor_variable_activo.valor_variable',
			'valor_variable' => 'plan_trabajo.valor_variable',
			'fecha_inicio_operacion' => 'activo.fecha_inicio_operacion',
			'agrupacion_tarea' => 'agrupador_tareas.nombre',
			'tipo_politica' => 'tipo_politica.nombre',
			'ultimo_valor_variable' => "(CASE WHEN count(valor_variable_activo.valor_variable) = 0 THEN variable_control_activo.valor_variable ELSE max(valor_variable_activo.valor_variable) END)",
			'ultima_fecha_variable' => "(CASE WHEN count(valor_variable_activo.valor_variable) = 0 THEN activo.fecha_inicio_operacion ELSE max(valor_variable_activo.fecha_lectura) END)",
		])
		->FROM('plan_trabajo')
		->JOIN('INNER JOIN', 'activo', 'activo.id_activo = plan_trabajo.id_activo AND activo.activate = 1')
		->JOIN('INNER JOIN', 'tarea_politica_frecuencia', 'plan_trabajo.id_tarea_politica = tarea_politica_frecuencia.id_tarea_politica AND tarea_politica_frecuencia.activate = 1')		
		->JOIN('INNER JOIN', 'tarea_politica' ,'tarea_politica.id_tarea_politica = plan_trabajo.id_tarea_politica AND tarea_politica.activate = 1')
		->JOIN('LEFT JOIN', 'tipo_politica', 'tarea_politica.id_tipo_politica = tipo_politica.id_tipo_politica')
		->JOIN('INNER JOIN', 'tarea_teorica' ,'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica AND tarea_teorica.activate = 1')
		->JOIN('INNER JOIN', 'accion', 'tarea_teorica.id_accion = accion.id_accion')
		->JOIN('LEFT JOIN', 'parte', 'tarea_teorica.id_parte = parte.id_parte')
		->JOIN('LEFT JOIN', 'complemento', 'tarea_teorica.id_complemento = complemento.id_complemento')
		->JOIN('LEFT JOIN', 'agrupador_tareas', 'agrupador_tareas.id_agrupador_tareas = tarea_teorica.agrupacion_tarea')
		->JOIN('INNER JOIN', 'variable_control_activo', 'variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.activate = 1')
		->JOIN('INNER JOIN', 'frecuencia', 'frecuencia.id_frecuencia = tarea_politica_frecuencia.id_frecuencia 
			AND frecuencia.id_variable_control = variable_control_activo.id_variable_control
		')
		->JOIN('INNER JOIN', 'variable_control', 'variable_control.id_variable_control = variable_control_activo.id_variable_control and variable_control.id_sistema_medida = frecuencia.id_sistema_medida')
		->JOIN('LEFT JOIN', 'valor_variable_activo','valor_variable_activo.id_activo = activo.id_activo AND valor_variable_activo.id_variable_control = variable_control.id_variable_control 
			AND valor_variable_activo.activate = 1'
		)
		->WHERE($cond)
		->groupBy('id_plan_trabajo,id_activo,codigo,nombre,frecuencia,variable_activo,valor_variable,fecha_inicio_operacion,agrupacion_tarea,tipo_politica');
	
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_plan_trabajo' => [
						'asc' => ['id_plan_trabajo' => SORT_ASC,],
						'desc' => ['id_plan_trabajo' => SORT_DESC,],
					],
					'id_activo' => [
						'asc' => ['id_activo' => SORT_ASC,],
						'desc' => ['id_activo' => SORT_DESC,],
					],
					'codigo' => [
						'asc' => ['codigo' => SORT_ASC,],
						'desc' => ['codigo' => SORT_DESC,],
					],
					'nombre' => [
						'asc' => ['nombre' => SORT_ASC,],
						'desc' => ['nombre' => SORT_DESC,],
					],
					'frecuencia' => [
						'asc' => ['frecuencia' => SORT_ASC,],
						'desc' => ['frecuencia' => SORT_DESC,],
					],
					'agrupacion_tarea' => [
						'asc' => ['agrupacion_tarea' => SORT_ASC,],
						'desc' => ['agrupacion_tarea' => SORT_DESC,],
					],
					'variable_activo' => [
						'asc' => ['variable_activo' => SORT_ASC,],
						'desc' => ['variable_activo' => SORT_DESC,],
					],
					'valor_variable' => [
						'asc' => ['valor_variable' => SORT_ASC,],
						'desc' => ['valor_variable' => SORT_DESC,],
					],
					'fecha_inicio_operacion' => [
						'asc' => ['fecha_inicio_operacion' => SORT_ASC,],
						'desc' => ['fecha_inicio_operacion' => SORT_DESC,],
					],
					'tipo_politica' => [
						'asc' => ['tipo_politica' => SORT_ASC,],
						'desc' => ['tipo_politica' => SORT_DESC,],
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
            'id_plan_trabajo' => $this->id_plan_trabajo,
            'plan_trabajo.valor_variable' => $this->valor_variable,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_final' => $this->fecha_final,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'plan_trabajo.id_activo' => $this->id_activo,
            'id_tarea_politica' => $this->id_tarea_politica,
            'f_ultima_ejecucion' => $this->f_ultima_ejecucion,
			'variable_control_activo.valor_variable' => $this->variable_activo,
        ]);

        $query->andFilterWhere(['like', "CONCAT(upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN upper(parte.nombre) ELSE upper(complemento.nombre) END))", trim($this->nombre)]);
        $query->andFilterWhere(['like', 'activo.codigo', trim($this->codigo)]);
        $query->andFilterWhere(['like', 'frecuencia.nombre', trim($this->frecuencia)]);
        $query->andFilterWhere(['like', 'agrupador_tareas.nombre', trim($this->agrupacion_tarea)]);
		$query->andFilterWhere(['like', 'tipo_politica.nombre', trim($this->tipo_politica)]);
        return $dataProvider;
    }
}
