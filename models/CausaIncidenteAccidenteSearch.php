<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CausaIncidenteAccidente;

/**
 * CausaIncidenteAccidenteSearch represents the model behind the search form of `app\models\CausaIncidenteAccidente`.
 */
class CausaIncidenteAccidenteSearch extends CausaIncidenteAccidente
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_opcion', 'usuario_id', 'activate', 'uso', 'default_system'], 'integer'],
            [['codigo', 'nombre', 'texto_ayuda', 'imagen', 'fecha_creacion'], 'safe'],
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
        $query = CausaIncidenteAccidente::find()
			->Where('uso=:uso AND id_empresa=:id_empresa',[':uso' => 1, ':id_empresa' => Yii::$app->user->identity->id_empresa]);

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
            'uso' => $this->uso,
            'default_system' => $this->default_system,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'texto_ayuda', $this->texto_ayuda])
            ->andFilterWhere(['like', 'imagen', $this->imagen]);

        return $dataProvider;
    }
}
