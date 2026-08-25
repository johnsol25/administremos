<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\IndicadorPesv;

/**
 * IndicadorPesvSearch represents the model behind the search form of `app\models\IndicadorPesv`.
 */
class IndicadorPesvSearch extends IndicadorPesv
{
	public $id_elemento;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_indicador_pesv', 'automatico', 'usuario_id', 'activate', 'id_version_pesv', 'id_empresa'], 'integer'],
            [['codigo', 'nombre', 'descripcion', 'objetivo', 'responsable', 'definicion', 'unidad_medida', 'fuente_informacion', 'nivel_optimo', 'nivel_aceptable', 'nivel_insuficiente', 'periodo_medicion', 'tipo', 'fecha_creacion', 'link', 'id_elemento'], 'safe'],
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
        $query = IndicadorPesv::find();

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
            'id_indicador_pesv' => $this->id_indicador_pesv,
            'automatico' => $this->automatico,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'indicador_pesv.activate' => $this->activate,
            'id_version_pesv' => $this->id_version_pesv,
            'id_empresa' => $this->id_empresa,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'objetivo', $this->objetivo])
            ->andFilterWhere(['like', 'responsable', $this->responsable])
            ->andFilterWhere(['like', 'definicion', $this->definicion])
            ->andFilterWhere(['like', 'unidad_medida', $this->unidad_medida])
            ->andFilterWhere(['like', 'fuente_informacion', $this->fuente_informacion])
            ->andFilterWhere(['like', 'nivel_optimo', $this->nivel_optimo])
            ->andFilterWhere(['like', 'nivel_aceptable', $this->nivel_aceptable])
            ->andFilterWhere(['like', 'nivel_insuficiente', $this->nivel_insuficiente])
            ->andFilterWhere(['like', 'periodo_medicion', $this->periodo_medicion])
            ->andFilterWhere(['like', 'tipo', $this->tipo])
            ->andFilterWhere(['like', 'link', $this->link]);

        return $dataProvider;
    }
}
