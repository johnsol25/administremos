<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ClasificacionConfiabilidadRrhh;

/**
 * ClasificacionConfiabilidadRrhhSearch represents the model behind the search form of `app\models\ClasificacionConfiabilidadRrhh`.
 */
class ClasificacionConfiabilidadRrhhSearch extends ClasificacionConfiabilidadRrhh
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_clas_conf_rrhh', 'clas_resu_espe_id', 'clas_etap_comp_id', 'tematica', 'sistema_medida_id', 'puntos_perdidos', 'responsable_id', 'usuario_id', 'activate','id_area', 'id_empresa','impacto_desempeno'], 'integer'],
            [['codigo', 'descripcion', 'calificacion', 'explicacion_calificacion', 'fuente_informacion', 'fecha_creacion'], 'safe'],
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
        $query = ClasificacionConfiabilidadRrhh::find();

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
            'id_clas_conf_rrhh' => $this->id_clas_conf_rrhh,
            'clas_resu_espe_id' => $this->clas_resu_espe_id,
            'clas_etap_comp_id' => $this->clas_etap_comp_id,
            'tematica' => $this->tematica,
            'sistema_medida_id' => $this->sistema_medida_id,
            'puntos_perdidos' => $this->puntos_perdidos,
            'responsable_id' => $this->responsable_id,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_area' => $this->id_area,
            'id_empresa' => $this->id_empresa,
            'impacto_desempeno' => $this->impacto_desempeno,
            
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'calificacion', $this->calificacion])
            ->andFilterWhere(['like', 'explicacion_calificacion', $this->explicacion_calificacion])
            ->andFilterWhere(['like', 'fuente_informacion', $this->fuente_informacion]);

        return $dataProvider;
    }
}
