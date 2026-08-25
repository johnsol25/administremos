<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Herramienta;

/**
 * HerramientaSearch represents the model behind the search form of `app\models\Herramienta`.
 */
class HerramientaSearch extends Herramienta
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_herramienta', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'fecha_creacion', 'id_parte'], 'safe'],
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
        $query = Herramienta::find()
			->innerJoin('parte', 'parte.id_parte = herramienta.id_parte AND parte.activate = 1');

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
            'id_herramienta' => $this->id_herramienta,
            'herramienta.usuario_id' => $this->usuario_id,
            'herramienta.fecha_creacion' => $this->fecha_creacion,
            'herramienta.activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'herramienta.codigo', $this->codigo])
            ->andFilterWhere(['like', 'herramienta.nombre', $this->nombre])
            ->andFilterWhere(['like', 'parte.referencia_inteligente', $this->id_parte]);

        return $dataProvider;
    }
}
