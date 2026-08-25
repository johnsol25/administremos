<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\AfectacionServicioOperacionAccidenteIncidente;

/**
 * AfectacionServicioOperacionAccidenteIncidenteSearch represents the model behind the search form of `app\models\AfectacionServicioOperacionAccidenteIncidente`.
 */
class AfectacionServicioOperacionAccidenteIncidenteSearch extends AfectacionServicioOperacionAccidenteIncidente
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_afectacion_servicio_operacion_accidente_incidente', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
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
        $query = AfectacionServicioOperacionAccidenteIncidente::find();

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
            'id_afectacion_servicio_operacion_accidente_incidente' => $this->id_afectacion_servicio_operacion_accidente_incidente,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => Yii::$app->user->identity->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
