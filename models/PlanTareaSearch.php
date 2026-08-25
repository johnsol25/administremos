<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Tarea;
use yii\db\Query;
/**
 * PlanTareaSearch represents the model behind the search form of `app\models\Tarea`.
 */
class PlanTareaSearch extends Tarea
{
	public $activo;
	public $politica;	
	public $tarea;
	public $estado;
	public $variable_control;
	public $fecha_inicio;
	public $fecha_fin;
	public $fecha_propuesta;
	public $valor_variable;
	
	
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'usuario_id', 'urgente', 'activate', 'id_zona_maquina', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_solicitud_trabajo', 'id_orden_trabajo', 'id_plan_trabajo', 'id_tarea_politica', 'id_activo', 'id_alistamiento'], 'integer'],
            [['observacion', 'fecha_inicio', 'fecha_fin', 'fecha_propuesta', 'fecha_creacion'], 'safe'],
            [['valor_var_propuesto', 'valor_var_actual'], 'number'],
            [['activo','politica','tarea','estado','variable_control','fecha_inicio','fecha_fin','fecha_propuesta','valor_variable'], 'string'],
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
		$query = (new Query())
	        ->SELECT([
				'id_activo' => 'tarea.id_activo',
				'activo' => '(CASE WHEN activo.placa THEN activo.placa ELSE activo.codigo END)',
				'politica' => 'politica.nombre',
	        	'id_tarea_politica' => 'tarea.id_tarea_politica',
	        	'id_tarea' => 'tarea.id_tarea',
	        	'tarea' => "CONCAT(trim(accion.nombre),' ',(CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN trim(parte.nombre) ELSE trim(complemento.nombre) END))",
				'estado' => "(CASE 
					WHEN tarea_estado.id_estado = ".Yii::$app->params['estado_cierre']." THEN 'EJECUTADA'
					ELSE 'PENDIENTE'
				END)",	
				'id_variable_control' => "variable_control.id_variable_control",
				'variable_control' => "variable_control.nombre",
				'fecha_inicio' => "CAST(tarea.fecha_inicio AS date)",
				'fecha_fin' => "CAST(tarea_estado.fecha_fin AS date)",
				'fecha_propuesta' => "tarea.fecha_propuesta",
				'valor_variable' => "(CASE WHEN tarea.valor_var_actual THEN tarea.valor_var_actual ELSE tarea.valor_var_propuesto END)",
	        ])
		->FROM('plan_trabajo')
		->JOIN('INNER JOIN', 'activo', 'activo.id_activo = plan_trabajo.id_activo AND activo.activate = 1')
		->JOIN('INNER JOIN', 'tarea', 'tarea.id_plan_trabajo = plan_trabajo.id_plan_trabajo AND tarea.activate = 1')
		->JOIN('INNER JOIN', 'tarea_politica', 'plan_trabajo.id_tarea_politica = tarea_politica.id_tarea_politica')
		->JOIN('INNER JOIN', 'politica', 'politica.id_politica = tarea_politica.id_politica')
		->JOIN('INNER JOIN', 'tarea_teorica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica')
		->JOIN('INNER JOIN', 'accion', 'accion.id_accion = tarea_teorica.id_accion')
		->JOIN('LEFT JOIN', 'parte', 'parte.id_parte = tarea_teorica.id_parte')
		->JOIN('LEFT JOIN', 'complemento', 'complemento.id_complemento = tarea_teorica.id_complemento') 
		->JOIN('INNER JOIN', 'tarea_estado', 'tarea_estado.id_tarea = tarea.id_tarea AND tarea_estado.activate = 1 AND tarea_estado.id_estado NOT IN ('.Yii::$app->params['estado_anulada'].','.Yii::$app->params['estado_cierre'].')')
		// ->JOIN('INNER JOIN', 'variable_control_activo', 'variable_control_activo.id_activo = activo.id_activo AND variable_control_activo.activate = 1')
		// ->JOIN('INNER JOIN', 'variable_control', 'variable_control.id_variable_control = variable_control_activo.id_variable_control')
		->JOIN('INNER JOIN', 'variable_control', 'variable_control.id_variable_control = tarea.id_variable_control')
		->orderBy('id_activo, id_tarea, fecha_propuesta ASC');
		
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'activo' => [
						'asc' => ['activo' => SORT_ASC,],
						'desc' => ['activo' => SORT_DESC,],
					],
					'tarea' => [
						'asc' => ['tarea' => SORT_ASC,],
						'desc' => ['tarea' => SORT_DESC,],
					],
					'politica' => [
						'asc' => ['politica' => SORT_ASC,],
						'desc' => ['politica' => SORT_DESC,],
					],
					'estado' => [
						'asc' => ['estado' => SORT_ASC,],
						'desc' => ['estado' => SORT_DESC,],
					],
					'variable_control' => [
						'asc' => ['variable_control' => SORT_ASC,],
						'desc' => ['variable_control' => SORT_DESC,],
					],
					'fecha_inicio' => [
						'asc' => ['fecha_inicio' => SORT_ASC,],
						'desc' => ['fecha_inicio' => SORT_DESC,],
					],
					'fecha_fin' => [
						'asc' => ['fecha_fin' => SORT_ASC,],
						'desc' => ['fecha_fin' => SORT_DESC,],
					],
					'fecha_propuesta' => [
						'asc' => ['fecha_propuesta' => SORT_ASC,],
						'desc' => ['fecha_propuesta' => SORT_DESC,],
					],
					'valor_variable' => [
						'asc' => ['valor_variable' => SORT_ASC,],
						'desc' => ['valor_variable' => SORT_DESC,],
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
            'CAST(tarea.fecha_propuesta AS date)' => $this->fecha_propuesta,
			'CAST(tarea.fecha_inicio AS date)' => $this->fecha_inicio,
			'CAST(tarea.fecha_fin AS date)' => $this->fecha_fin,
			'(CASE WHEN tarea.valor_var_actual THEN tarea.valor_var_actual ELSE tarea.valor_var_propuesto END)' => $this->valor_variable,
        ]);

        $query->andFilterWhere(['like', 'politica.nombre', $this->politica]);
        $query->andFilterWhere(['like', '(CASE WHEN activo.placa THEN activo.placa ELSE activo.codigo END)', $this->activo]);
        $query->andFilterWhere(['like', "CONCAT(trim(accion.nombre),' ',(CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN trim(parte.nombre) ELSE trim(complemento.nombre) END))", $this->tarea]);
        $query->andFilterWhere(['like', "(CASE WHEN tarea_estado.id_estado = ".Yii::$app->params['estado_cierre']." THEN 'EJECUTADA' ELSE 'PENDIENTE' END)", $this->estado]);
        $query->andFilterWhere(['like', 'variable_control.nombre', $this->variable_control]);		

        return $dataProvider;
    }
}
