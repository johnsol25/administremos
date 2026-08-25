<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TipoAlistamiento;

/**
 * TipoAlistamientoSearch represents the model behind the search form of `app\models\TipoAlistamiento`.
 */
class TipoAlistamientoSearch extends TipoAlistamiento
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tipo_alistamiento', 'id_marca', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'imagen1', 'imagen2', 'clase', 'fecha_creacion'], 'safe'],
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
        $query = TipoAlistamiento::find();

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
            'id_tipo_alistamiento' => $this->id_tipo_alistamiento,
            'id_marca' => $this->id_marca,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'imagen1', $this->imagen1])
            ->andFilterWhere(['like', 'imagen2', $this->imagen2])
            ->andFilterWhere(['like', 'clase', $this->clase]);

        return $dataProvider;
    }
}
