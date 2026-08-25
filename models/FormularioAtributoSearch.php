<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\FormularioAtributo;

/**
 * FormularioAtributoSearch represents the model behind the search form of `app\models\FormularioAtributo`.
 */
class FormularioAtributoSearch extends FormularioAtributo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_formulario_atributo', 'usuario_id', 'activate', 'id_empresa', 'orden'], 'integer'],
            [['codigo', 'nombre', 'tipo', 'url', 'nombre_tabladb', 'texto_ayuda', 'fecha_creacion'], 'safe'],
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
        $query = FormularioAtributo::find();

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
            'id_formulario_atributo' => $this->id_formulario_atributo,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_empresa' => Yii::$app->user->identity->id_empresa,
            'orden' => $this->orden,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'url', $this->url])
            ->andFilterWhere(['like', 'nombre_tabladb', $this->nombre_tabladb])
            ->andFilterWhere(['like', 'texto_ayuda', $this->texto_ayuda]);

        return $dataProvider;
    }
}