<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\SubGrupoInventario;

/**
 * SubGrupoInventarioSearch represents the model behind the search form of `app\models\SubGrupoInventario`.
 */
class SubGrupoInventarioSearch extends SubGrupoInventario
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_grupo_inventario', 'grupo_inventario_padre_id', 'id_empresa', 'usuario_id', 'activate'], 'integer'],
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
        $query = SubGrupoInventario::find()
            ->where('grupo_inventario_padre_id is not null');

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
            'id_grupo_inventario' => $this->id_grupo_inventario,
            'grupo_inventario_padre_id' => $this->grupo_inventario_padre_id,
            'id_empresa' => $this->id_empresa,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
