<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CausaInmediata;

/**
 * CausaInmediataSearch represents the model behind the search form of `app\models\CausaInmediata`.
 */
class CausaInmediataSearch extends CausaInmediata
{
	public $id_area;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_inmediata', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'fecha_creacion'], 'safe'],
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
        $query = CausaInmediata::find()
			->leftJoin('causa_inmediata_area', 'causa_inmediata_area.id_causa_inmediata = causa_inmediata.id_causa_inmediata AND causa_inmediata_area.activate = 1');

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
            'id_causa_inmediata' => $this->id_causa_inmediata,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
