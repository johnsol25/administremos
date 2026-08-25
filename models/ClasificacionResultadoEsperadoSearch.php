<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ClasificacionResultadoEsperado;

/**
 * ClasificacionResultadoEsperadoSearch represents the model behind the search form of `app\models\ClasificacionResultadoEsperado`.
 */
class ClasificacionResultadoEsperadoSearch extends ClasificacionResultadoEsperado
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_clas_resu_espe', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'descripcion', 'fecha_creacion'], 'safe'],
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
        $query = ClasificacionResultadoEsperado::find();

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
            'id_clas_resu_espe' => $this->id_clas_resu_espe,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion]);

        return $dataProvider;
    }
}
