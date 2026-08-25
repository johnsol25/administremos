<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CausaBasica;

/**
 * CausaBasicaSearch represents the model behind the search form of `app\models\CausaBasica`.
 */
class CausaBasicaSearch extends CausaBasica
{
	public $id_area;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_basica', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'uso', 'fecha_creacion'], 'safe'],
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
        $query = CausaBasica::find()
			->leftJoin('causa_basica_area', 'causa_basica_area.id_causa_basica = causa_basica.id_causa_basica AND causa_basica_area.activate = 1');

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
            // 'id_causa_basica' => $this->id_causa_basica,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'causa_basica.activate' => $this->activate,
			'id_area' => $this->id_area,
			// 'uso' => $this->uso,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'uso', $this->uso])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
