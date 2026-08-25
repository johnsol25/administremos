<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TematicaBitacora;

/**
 * TematicaBitacoraSearch represents the model behind the search form of `app\models\TematicaBitacora`.
 */
class TematicaBitacoraSearch extends TematicaBitacora
{
	public $subproceso;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tematica_bitacora', 'usuario_id', 'nivel', 'activate'], 'integer'],
            [['codigo', 'nombre', 'subproceso', 'fecha_creacion'], 'safe'],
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
        $query = TematicaBitacora::find()
			->leftJoin('tematica_bitacora_subproceso', 'tematica_bitacora_subproceso.id_tematica_bitacora = tematica_bitacora.id_tematica_bitacora AND tematica_bitacora_subproceso.activate = 1')
			->leftJoin('subproceso', 'tematica_bitacora_subproceso.id_subproceso = subproceso.id_subproceso');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,

			'sort' => [
				'attributes' => [
					'codigo' => [
						'asc' => ['tematica_bitacora.codigo' => SORT_ASC,],
						'desc' => ['tematica_bitacora.codigo' => SORT_DESC,],
					],
					'nombre' => [
						'asc' => ['tematica_bitacora.nombre' => SORT_ASC,],
						'desc' => ['tematica_bitacora.nombre' => SORT_DESC,],
					],
					'nivel' => [
						'asc' => ['tematica_bitacora.nivel' => SORT_ASC,],
						'desc' => ['tematica_bitacora.nivel' => SORT_DESC,],
					],
					'subproceso' => [
						'asc' => ['subproceso.nombre' => SORT_ASC,],
						'desc' => ['subproceso.nombre' => SORT_DESC,],
					],
					'activate' => [
						'asc' => ['tematica_bitacora.activate' => SORT_ASC,],
						'desc' => ['tematica_bitacora.activate' => SORT_DESC,],
					],
					
					
				]
			]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_tematica_bitacora' => $this->id_tematica_bitacora,
            'nivel' => $this->nivel,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'tematica_bitacora.activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'tematica_bitacora.codigo', $this->codigo])
            ->andFilterWhere(['like', 'subproceso.nombre', $this->subproceso])
            ->andFilterWhere(['like', 'tematica_bitacora.nombre', $this->nombre]);

        return $dataProvider;
    }
}
