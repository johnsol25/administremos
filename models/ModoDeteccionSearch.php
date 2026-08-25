<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ModoDeteccion;

/**
 * MonitoreoCondicionSearch represents the model behind the search form of `app\models\ModoDeteccion`.
 */
class ModoDeteccionSearch extends ModoDeteccion
{
	public $id_area;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_modo_deteccion', 'usuario_id', 'id_area', 'uso', 'activate'], 'integer'],
            [['codigo', 'nombre', 'ponderacion', 'fecha_creacion'], 'safe'],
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
        $query = ModoDeteccion::find()
			->leftJoin('modo_deteccion_area', 'modo_deteccion_area.id_modo_deteccion = modo_deteccion.id_modo_deteccion AND modo_deteccion_area.activate = 1');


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
            'id_modo_deteccion' => $this->id_modo_deteccion,
            'ponderacion' => $this->ponderacion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'modo_deteccion.activate' => $this->activate,
            'id_area' => $this->id_area,
            'uso' => $this->uso,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
