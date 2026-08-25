<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CronogramaCapacitacionPesv;

/**
 * CronogramaCapacitacionPesvSearch represents the model behind the search form of `app\models\CronogramaCapacitacionPesv`.
 */
class CronogramaCapacitacionPesvSearch extends CronogramaCapacitacionPesv
{
    public $nombre;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cronograma_capacitacion_pesv', 'intensidad_horaria', 'periodicidad_meses', 'usuario_id', 'activate', 'id_modelo_evaluacion', 'id_version_pesv'], 'integer'],
            [['codigo', 'actor_vial', 'tema', 'responsable', 'entidad_responsable', 'cantidad_personas_capacitadas_planeacion', 'cantidad_personas_capacitadas_ejecucion', 'fecha_inicio_ejecucion', 'recursos', 'numero_aciertos_aprobacion', 'fecha_cumplimiento_inicial', 'fecha_cumplimiento', 'fecha_creacion', 'nombre'], 'safe'],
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
        $query = CronogramaCapacitacionPesv::find();

        // add conditions that should always apply here

        $query->joinWith(['modeloEvaluacion']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5,
            ],
        ]);

        $dataProvider->sort->attributes['nombre'] = [
            'asc' => ['nombre' => SORT_ASC],
            'desc' => ['nombre' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_cronograma_capacitacion_pesv' => $this->id_cronograma_capacitacion_pesv,
            'intensidad_horaria' => $this->intensidad_horaria,
            'periodicidad_meses' => $this->periodicidad_meses,
            'cantidad_personas_capacitadas_planeacion' => $this->cantidad_personas_capacitadas_planeacion,
            'cantidad_personas_capacitadas_ejecucion' => $this->cantidad_personas_capacitadas_ejecucion,
            'fecha_inicio_ejecucion' => $this->fecha_inicio_ejecucion,
            'fecha_cumplimiento_inicial' => $this->fecha_cumplimiento_inicial,
            'fecha_cumplimiento' => $this->fecha_cumplimiento,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_modelo_evaluacion' => $this->id_modelo_evaluacion,
            'id_version_pesv' => $this->id_version_pesv,
            'cronograma_capacitacion_pesv.activate' => 1,
            'cronograma_capacitacion_pesv.id_version_pesv' => Yii::$app->user->identity->id_version_pesv,
        ]);

        $query->andFilterWhere(['like', 'cronograma_capacitacion_pesv.codigo', $this->codigo])
            ->andFilterWhere(['like', 'actor_vial', $this->actor_vial])
            ->andFilterWhere(['like', 'tema', $this->tema])
            ->andFilterWhere(['like', 'responsable', $this->responsable])
            ->andFilterWhere(['like', 'entidad_responsable', $this->entidad_responsable])
            ->andFilterWhere(['like', 'recursos', $this->recursos])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'numero_aciertos_aprobacion', $this->numero_aciertos_aprobacion]);

        return $dataProvider;
    }

    public function estadisticaIndicadorCapacitacion(){
        $arraY_data = [];
        $query = "
            SELECT count(fecha_inicio_ejecucion) AS ejecucion, count(fecha_cumplimiento) AS cumplidas
            FROM cronograma_capacitacion_pesv 
            WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activate = 1
        ";
        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_data['ejecucion']=$result[0]['ejecucion'];
        $array_data['cumplidas']=$result[0]['cumplidas'];

        $query = "
            SELECT
                cumplimiento, COUNT(cumplimiento) AS cant
            FROM (
                SELECT
                    CASE
                        WHEN fecha_inicio_ejecucion <= fecha_cumplimiento AND fecha_cumplimiento <= fecha_cumplimiento_inicial AND fecha_cumplimiento IS NOT NULL THEN 'Realizadas a tiempo' 
                        WHEN fecha_cumplimiento IS NULL THEN 'Sin realizar'
                        ELSE 'Realizadas tarde' END
                    AS cumplimiento
                FROM cronograma_capacitacion_pesv WHERE id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND activate = 1
            ) AS A
            GROUP BY 1
        ";
        $result = Yii::$app->db->createCommand($query)->queryAll();
        foreach ($result as $key => $value) {
           $array_data['momento'][$value['cumplimiento']] = $value['cant'];
        }
        return $array_data;
    }
}
