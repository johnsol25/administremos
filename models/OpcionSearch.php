<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Opcion;

/**
 * OpcionSearch represents the model behind the search form of `app\models\Opcion`.
 */
class OpcionSearch extends Opcion
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_opcion', 'usuario_id', 'activate', 'uso', 'default_system', 'id_empresa'], 'integer'],
            [['codigo', 'nombre', 'texto_ayuda', 'imagen', 'fecha_creacion', 'valor'], 'safe'],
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
        $query = Opcion::find();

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
            'id_opcion' => $this->id_opcion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'default_system' => $this->default_system,
            'id_empresa' => $this->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'texto_ayuda', $this->texto_ayuda])
            ->andFilterWhere(['like', 'imagen', $this->imagen])
            ->andFilterWhere(['like', 'valor', $this->valor])
            ->andFilterWhere(['!=', 'uso', 1]);

        return $dataProvider;
    }
}
