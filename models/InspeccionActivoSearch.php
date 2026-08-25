<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\InspeccionActivo;

/**
 * InspeccionActivoSearch represents the model behind the search form of `app\models\InspeccionActivo`.
 */
class InspeccionActivoSearch extends InspeccionActivo
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_inspeccion_activo', 'nro_inspeccion', 'id_activo_padre', 'id_variable_control', 'usuario_id', 'activate'], 'integer'],
            [['id_activo'], 'string'],
            [['fecha_inspeccion', 'fecha_creacion'], 'safe'],
            [['valor_externo', 'valor_central', 'valor_interno', 'valor_encontrado', 'valor_variable_control_actual'], 'number'],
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
		// echo "<pre>";print_r($params['InspeccionActivoSearch']['id_activo']);
		// $cond = '';
		if($params['InspeccionActivoSearch']['id_activo']){
			$activo = Activo::find()
				->select('id_activo')
				// ->where("nombre like '%".$params['InspeccionActivoSearch']['id_activo']."%'")
				->where("nombre=:nombre", ["nombre" => $params['InspeccionActivoSearch']['id_activo']])
			->One();
			$id_activo = $activo->attributes['id_activo'];
		}

		// die($id_activo);

        $query = InspeccionActivo::find();
		// ->where($cond);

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
            'id_inspeccion_activo' => $this->id_inspeccion_activo,
            'fecha_inspeccion' => $this->fecha_inspeccion,
            'nro_inspeccion' => $this->nro_inspeccion,
            'id_activo_padre' => $this->id_activo_padre,
            'id_activo' => $id_activo,
            'valor_externo' => $this->valor_externo,
            'valor_central' => $this->valor_central,
            'valor_interno' => $this->valor_interno,
            'valor_encontrado' => $this->valor_encontrado,
            'id_variable_control' => $this->id_variable_control,
            'valor_variable_control_actual' => $this->valor_variable_control_actual,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
        ]);

        return $dataProvider;
    }
}
