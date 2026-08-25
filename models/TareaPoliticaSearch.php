<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TareaPolitica;

/**
 * TareaPoliticaSearch represents the model behind the search form of `app\models\TareaPolitica`.
 */
class TareaPoliticaSearch extends TareaPolitica
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_politica', 'ejecuciones', 'usuario_id', 'activate', 'id_tarea_teorica', 'id_politica', 'tarea_politica_padre_id'], 'integer'],
            [['codigo', 'fecha_creacion'], 'safe'],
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
        $query = TareaPolitica::find();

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
            'id_tarea_politica' => $this->id_tarea_politica,
            'ejecuciones' => $this->ejecuciones,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_tarea_teorica' => $this->id_tarea_teorica,
            'id_politica' => $this->id_politica,
            'tarea_politica_padre_id' => $this->tarea_politica_padre_id,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo]);

        return $dataProvider;
    }
}
