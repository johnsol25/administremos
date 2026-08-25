<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Sintoma;

/**
 * SintomaSearch represents the model behind the search form of `app\models\Sintoma`.
 */
class SintomaSearch extends Sintoma
{
	public $id_area;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_sintoma', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'id_area', 'nombre', 'uso', 'fecha_creacion'], 'safe'],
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
        $query = Sintoma::find()
			->leftJoin('sintoma_area', 'sintoma_area.id_sintoma = sintoma.id_sintoma AND sintoma_area.activate = 1');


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
            'id_sintoma' => $this->id_sintoma,
            'uso' => $this->uso,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
			'id_area' => $this->id_area,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
