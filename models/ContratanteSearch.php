<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Contratante;

/**
 * ContratanteSearch represents the model behind the search form of `app\models\Contratante`.
 */
class ContratanteSearch extends Contratante
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_contratante', 'calificacion', 'celular', 'telefono', 'usuario_id', 'activate', 'id_empresa', 'id_ciudad'], 'integer'],
            [['codigo', 'descripcion', 'observaciones', 'nombre_comercial', 'id_tributaria', 'fax', 'apartado_postal', 'direccion', 'correo_electronico', 'fecha_creacion'], 'safe'],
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
        $query = Contratante::find();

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
            'id_contratante' => $this->id_contratante,
            'calificacion' => $this->calificacion,
            'celular' => $this->celular,
            'telefono' => $this->telefono,
            'fecha_creacion' => $this->fecha_creacion,
            'usuario_id' => $this->usuario_id,
            'activate' => $this->activate,
            'id_empresa' => $this->id_empresa,
            'id_ciudad' => $this->id_ciudad,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'observaciones', $this->observaciones])
            ->andFilterWhere(['like', 'nombre_comercial', $this->nombre_comercial])
            ->andFilterWhere(['like', 'id_tributaria', $this->id_tributaria])
            ->andFilterWhere(['like', 'fax', $this->fax])
            ->andFilterWhere(['like', 'apartado_postal', $this->apartado_postal])
            ->andFilterWhere(['like', 'direccion', $this->direccion])
            ->andFilterWhere(['like', 'correo_electronico', $this->correo_electronico]);

        return $dataProvider;
    }
}
