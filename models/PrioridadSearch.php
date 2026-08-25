<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Prioridad;

/**
 * PrioridadSearch represents the model behind the search form of `app\models\Prioridad`.
 */
class PrioridadSearch extends Prioridad
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_prioridad', 'ponderacion', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'descripcion', 'ejemplos', 'uso', 'fecha_creacion'], 'safe'],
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
        $query = Prioridad::find();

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
            'id_prioridad' => $this->id_prioridad,
            'ponderacion' => $this->ponderacion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'ejemplos', $this->ejemplos])
            ->andFilterWhere(['like', 'uso', $this->uso]);

        return $dataProvider;
    }
}
