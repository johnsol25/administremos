<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CronogramaImplementacionPesv;

/**
 * CronogramaImplementacionPesvSearch represents the model behind the search form of `app\models\CronogramaImplementacionPesv`.
 */
class CronogramaImplementacionPesvSearch extends CronogramaImplementacionPesv
{
    public $nombre;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cronograma_implementacion_pesv', 'usuario_id', 'activate', 'id_elemento', 'id_version_pesv'], 'integer'],
            [['codigo', 'actividad', 'estado', 'fecha_inicio', 'fecha_terminacion_inicial', 'fecha_terminacion','responsable_principal', 'entregable', 'observacion', 'fecha_creacion','nombre'], 'safe'],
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
        $query = CronogramaImplementacionPesv::find();

        // add conditions that should always apply here

        $query->joinWith(['elemento']);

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
            'id_cronograma_implementacion_pesv' => $this->id_cronograma_implementacion_pesv,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_terminacion_inicial' => $this->fecha_terminacion_inicial,
            'fecha_terminacion' => $this->fecha_terminacion,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_elemento' => $this->id_elemento,
            'id_version_pesv' => $this->id_version_pesv,
            'cronograma_implementacion_pesv.activate' => 1,
            'cronograma_implementacion_pesv.id_version_pesv' => Yii::$app->user->identity->id_version_pesv,
        ]);

        $query->andFilterWhere(['like', 'cronograma_implementacion_pesv.codigo', $this->codigo])
            ->andFilterWhere(['like', 'actividad', $this->actividad])
            ->andFilterWhere(['like', 'estado', $this->estado])
            ->andFilterWhere(['like', 'responsable_principal', $this->responsable_principal])
            ->andFilterWhere(['like', 'entregable', $this->entregable])
            ->andFilterWhere(['like', 'nombre', $this->nombre])
            ->andFilterWhere(['like', 'observacion', $this->observacion]);

        return $dataProvider;
    }

    public function estadisticaIndicadorImplementacion(){
        $query = "
            SELECT estado, count(estado) AS cant 
            FROM cronograma_implementacion_pesv 
            WHERE activate = 1 AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
            GROUP BY estado
        ";
        $result = Yii::$app->db->createCommand($query)->queryAll();
        


        return $result = Yii::$app->db->createCommand($query)->queryAll();
    }
}
