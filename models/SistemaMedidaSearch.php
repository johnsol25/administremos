<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SistemaMedida;

/**
 * SistemaMedidaSearch represents the model behind the search form of `app\models\SistemaMedida`.
 */
class SistemaMedidaSearch extends SistemaMedida
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_sistema_medida', 'sistema_medida_padre_id', 'id_empresa', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'tipo', 'fecha_creacion'], 'safe'],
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
        $query = SistemaMedida::find()
            ->where("tipo = 'S'");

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
            'id_sistema_medida' => $this->id_sistema_medida,
            'sistema_medida_padre_id' => $this->sistema_medida_padre_id,
            'id_empresa' => $this->id_empresa,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'tipo', $this->tipo]);

        return $dataProvider;
    }
}
