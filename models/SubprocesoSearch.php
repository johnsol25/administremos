<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Subproceso;

/**
 * SubprocesoSearch represents the model behind the search form of `app\models\Subproceso`.
 */
class SubprocesoSearch extends Subproceso
{
	public $id_area;
	public $clasificacion;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_subproceso', 'id_area', 'ponderacion', 'usuario_id', 'clasificacion', 'activate'], 'integer'],
            [['codigo', 'id_area', 'nombre', 'fecha_creacion'], 'safe'],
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
        $query = Subproceso::find()
			->innerJoin('subproceso_area', 'subproceso_area.id_subproceso = subproceso.id_subproceso AND subproceso_area.activate = 1')
			->innerJoin('subproceso_clasificacion', 'subproceso_clasificacion.id_subproceso = subproceso.id_subproceso AND subproceso_clasificacion.activate = 1');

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
            'id_subproceso' => $this->id_subproceso,
			'ponderacion' => $this->ponderacion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'subproceso_clasificacion.clasificacion' => $this->clasificacion,
            'subproceso.activate' => $this->activate,
            'id_area' => $this->id_area,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
