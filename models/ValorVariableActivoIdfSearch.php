<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ValorVariableActivoIdf;

/**
 * ValorVariableActivoIdfSearch represents the model behind the search form of `app\models\ValorVariableActivoIdf`.
 */
class ValorVariableActivoIdfSearch extends ValorVariableActivoIdf
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_valor_variable_activo_idf', 'usuario_id', 'activate'], 'integer'],
            [['id_variable_control', 'id_activo','fuente_actualizacion'], 'string'],
            [['valor_variable'], 'number'],
            [['fecha_creacion', 'fecha_lectura'], 'safe'],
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
		// echo "<pre>";print_r($params);die;
		$cond = "variable_control.nombre like '%".$params['ValorVariableActivoIdfSearch']['id_variable_control']."%'";
		$cond.= "AND (activo.codigo like '%".$params['ValorVariableActivoIdfSearch']['id_activo']."%')";
        $query = ValorVariableActivoIdf::find()
			->innerJoin('variable_control', 'variable_control.id_variable_control = valor_variable_activo_idf.id_variable_control')
			->innerJoin('activo', 'activo.id_activo = valor_variable_activo_idf.id_activo')
		->where($cond);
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
// die($this->fecha_lectura);
        // grid filtering conditions
        $query->andFilterWhere([
            'id_valor_variable_activo_idf' => $this->id_valor_variable_activo_idf,
            'valor_variable' => $this->valor_variable,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'CAST(fecha_lectura as date)' => $this->fecha_lectura,
            'valor_variable_activo_idf.activate' => $this->activate,
			'fuente_actualizacion' => $this->fuente_actualizacion,
            // 'id_activo' => $this->id_activo,
            // 'id_variable_control' => $this->id_variable_control,
        ]);

        return $dataProvider;
    }
}
