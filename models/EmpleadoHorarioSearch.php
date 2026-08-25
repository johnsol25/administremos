<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\EmpleadoHorario;

/**
 * EmpleadoHorarioSearch represents the model behind the search form of `app\models\EmpleadoHorario`.
 */
class EmpleadoHorarioSearch extends EmpleadoHorario
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado_horario', /*'id_empleado',*/ 'id_turno', 'id_subproceso', 'usuario_id', 'activate'], 'integer'],
            [['id_empleado', 'fecha_inicio', 'hora_inicio', 'fecha_fin', 'hora_fin', 'fecha_creacion'], 'safe'],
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
        $query = EmpleadoHorario::find()
			->innerJoin('empleado','empleado_horario.id_empleado = empleado.id_empleado')
			->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
			->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND id_area = '.$params['id_area']);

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
            'id_empleado_horario' => $this->id_empleado_horario,
            // 'id_empleado' => $this->id_empleado,
            'id_turno' => $this->id_turno,
            'id_subproceso' => $this->id_subproceso,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', "CONCAT(TRIM(emplehiddenInputado.nombre),' ',TRIM(empleado.apellido))", $this->id_empleado])
				->andFilterWhere(['like', "fecha_inicio", $this->fecha_inicio])
				->andFilterWhere(['like', "hora_inicio", $this->hora_inicio])
				->andFilterWhere(['like', "fecha_fin", $this->fecha_fin])
				->andFilterWhere(['like', "hora_fin", $this->hora_fin]);

        return $dataProvider;
    }
}
