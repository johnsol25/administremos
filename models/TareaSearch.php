<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Tarea;

/**
 * TareaSearch represents the model behind the search form of `app\models\Tarea`.
 */
class TareaSearch extends Tarea
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'usuario_id', 'urgente', 'activate', 'id_zona_maquina', 'id_responsable', 'id_oficio', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_solicitud_trabajo', 'id_orden_trabajo', 'id_plan_trabajo', 'id_tarea_politica', 'id_activo', 'id_alistamiento'], 'integer'],
            [['observacion', 'fecha_inicio', 'fecha_fin', 'fecha_propuesta', 'fecha_ultimo_manto', 'fecha_proximo_manto', 'fecha_creacion'], 'safe'],
            [['incremento_diario', 'valor_var_cierre'], 'number'],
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
        $query = Tarea::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_tarea' => $this->id_tarea,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'usuario_id' => $this->usuario_id,
            'incremento_diario' => $this->incremento_diario,
            'valor_var_cierre' => $this->valor_var_cierre,
            'fecha_propuesta' => $this->fecha_propuesta,
            'fecha_ultimo_manto' => $this->fecha_ultimo_manto,
            'fecha_proximo_manto' => $this->fecha_proximo_manto,
            'urgente' => $this->urgente,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_zona_maquina' => $this->id_zona_maquina,
            'id_responsable' => $this->id_responsable,
            'id_oficio' => $this->id_oficio,
            'id_sintoma' => $this->id_sintoma,
            'id_prioridad' => $this->id_prioridad,
            'id_causa_basica' => $this->id_causa_basica,
            'id_solicitud_trabajo' => $this->id_solicitud_trabajo,
            'id_orden_trabajo' => $this->id_orden_trabajo,
            'id_plan_trabajo' => $this->id_plan_trabajo,
            'id_tarea_politica' => $this->id_tarea_politica,
            'id_activo' => $this->id_activo,
            'id_alistamiento' => $this->id_alistamiento,
        ]);

        $query->andFilterWhere(['like', 'observacion', $this->observacion]);

        return $dataProvider;
    }
}
