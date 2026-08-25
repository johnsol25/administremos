<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\VariableControl;

/**
 * VariableControlSearch represents the model behind the search form of `app\models\VariableControl`.
 */
class VariableControlSearch extends VariableControl
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_variable_control', 'usuario_id', 'activate', 'id_empresa', 'id_sistema_medida', 'ponderacion'], 'integer'],
            [['codigo', 'nombre', 'fecha_creacion', 'id_sistema_medida', 'uso'], 'safe'],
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
		
		// echo "<pre>";print_r($params);die;
		
        $query = VariableControl::find();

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
            'id_variable_control' => $this->id_variable_control,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => $this->id_empresa,
            'id_sistema_medida' => $this->id_sistema_medida,
            'uso' => $this->uso,
			'ponderacion' => $this->ponderacion,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);
            // ->andFilterWhere(['=', 'uso3', $this->uso]);

        return $dataProvider;
    }
}
