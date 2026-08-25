<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Departamento;

/**
 * DepartamentoSearch represents the model behind the search form of `app\models\Departamento`.
 */
class DepartamentoSearch extends Departamento
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_departamento', 'usuario_id', 'activate', 'id_pais', 'id_empresa'], 'integer'],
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
        $query = Departamento::find()
            ->innerJoin('pais', 'pais.id_pais = departamento.id_pais')
            ->andWhere(['pais.activate' => 1]);        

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
            'id_departamento' => $this->id_departamento,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'departamento.activate' => $this->activate,
            'departamento.id_pais' => $this->id_pais,
            'id_empresa' => $this->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'departamento.codigo', $this->codigo])
            ->andFilterWhere(['like', 'departamento.nombre', $this->nombre]);

        return $dataProvider;
    }
}
