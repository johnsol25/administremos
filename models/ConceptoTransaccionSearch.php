<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ConceptoTransaccion;

/**
 * ConceptoTransaccionSearch represents the model behind the search form of `app\models\ConceptoTransaccion`.
 */
class ConceptoTransaccionSearch extends ConceptoTransaccion
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_concepto_transaccion', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['codigo', 'nombre', 'descripcion', 'fecha_creacion', 'uso'], 'safe'],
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
        $query = ConceptoTransaccion::find();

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
            'id_concepto_transaccion' => $this->id_concepto_transaccion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => $this->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'uso', $this->uso]);

        return $dataProvider;
    }
}
