<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\EmpleadoAtributo;

/**
 * EmpleadoAtributoSearch represents the model behind the search form of `app\models\EmpleadoAtributo`.
 */
class EmpleadoAtributoSearch extends EmpleadoAtributo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado_atributo', 'proceso', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'integer'],
            [['nombre', 'tipo', 'texto_ayuda', 'fecha_creacion'], 'safe'],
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
        $query = EmpleadoAtributo::find();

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
            'id_empleado_atributo' => $this->id_empleado_atributo,
            'proceso' => $this->proceso,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => $this->id_empresa,
            'orden' => $this->orden,
        ]);

        $query->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'texto_ayuda', $this->texto_ayuda]);

        return $dataProvider;
    }
}
