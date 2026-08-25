<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Proveedor;

/**
 * ProveedorSearch represents the model behind the search form of `app\models\Proveedor`.
 */
class ProveedorSearch extends Proveedor
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_proveedor', 'id_tributaria', 'calificacion', 'celular', 'telefono', 'usuario_id', 'activate', 'id_ciudad'], 'integer'],
            [['codigo', 'descripcion', 'observaciones', 'tipo', 'fax', 'apartado_postal', 'direccion', 'correo_electronico', 'productos_servicios', 'fecha_creacion'], 'safe'],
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
        $query = Proveedor::find();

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
            'id_proveedor' => $this->id_proveedor,
            'id_tributaria' => $this->id_tributaria,
            'calificacion' => $this->calificacion,
            'celular' => $this->celular,
            'telefono' => $this->telefono,
            'fecha_creacion' => $this->fecha_creacion,
            'usuario_id' => $this->usuario_id,
            'activate' => $this->activate,
            'id_ciudad' => $this->id_ciudad,
			'id_empresa' => Yii::$app->user->identity->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'observaciones', $this->observaciones])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'fax', $this->fax])
            ->andFilterWhere(['like', 'apartado_postal', $this->apartado_postal])
            ->andFilterWhere(['like', 'direccion', $this->direccion])
            ->andFilterWhere(['like', 'correo_electronico', $this->correo_electronico])
            ->andFilterWhere(['like', 'productos_servicios', $this->productos_servicios]);

        return $dataProvider;
    }
}
