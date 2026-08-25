<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Formulario;

/**
 * FormularioSearch represents the model behind the search form of `app\models\Formulario`.
 */
class FormularioSearch extends Formulario
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_formulario', 'id_elemento', 'elemento_padre_id', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['codigo', 'nombre', 'id_elemento', 'elemento_padre_id', 'texto_ayuda', 'imagen', 'fecha_creacion'], 'safe'],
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
        $query = Formulario::find();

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
            'id_formulario' => $this->id_formulario,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => Yii::$app->user->identity->id_empresa,
            'elemento_padre_id' => $this->elemento_padre_id,
            'id_elemento' => $this->id_elemento,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'texto_ayuda', $this->texto_ayuda])
            ->andFilterWhere(['like', 'imagen', $this->imagen]);

        return $dataProvider;
    }
}
