<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Frecuencia;

/**
 * FrecuenciaSearch represents the model behind the search form of `app\models\Frecuencia`.
 */
class FrecuenciaSearch extends Frecuencia
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_frecuencia', 'ponderacion', 'usuario_id', 'activate', 'id_variable_control', 'id_sistema_medida', 'valor'], 'integer'],
            [['codigo', 'nombre', 'fecha_creacion', 'valor'], 'safe'],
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
        $query = Frecuencia::find();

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
            'id_frecuencia' => $this->id_frecuencia,
			'ponderacion' => $this->ponderacion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_variable_control' => $this->id_variable_control,
            'id_sistema_medida' => $this->id_sistema_medida,
            'valor' => $this->valor,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
