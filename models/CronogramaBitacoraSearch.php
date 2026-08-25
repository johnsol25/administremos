<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CronogramaBitacora;
use yii\db\Query;

/**
 * CronogramaBitacoraSearch represents the model behind the search form of `app\models\CronogramaBitacora`.
 */
class CronogramaBitacoraSearch extends CronogramaBitacora
{
    public $id_area;
    public $id_tematica_bitacora_1;
    public $id_tematica_bitacora_2;
    public $id_tematica_bitacora_3;
	
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cronograma_bitacora', 'usuario_id', 'activate', 'id_area', 'id_subproceso', 'id_modo_deteccion', 'id_version_pesv'], 'integer'],
            [['id_cronograma_bitacora','codigo', 'actividad', 'estado', 'numero_criticidad', 'porcentaje_avance', 'fecha_inicio', 'fecha_terminacion_inicial', 'fecha_terminacion', 'responsable_principal', 'entregable', 'observacion', 'fecha_creacion', 'nombre', 'id_tematica_bitacora_1', 'id_tematica_bitacora_2', 'id_tematica_bitacora_3','id_causa_basica','cronograma_bitacora_padre_id'], 'safe'],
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
		$cond = '1=1';
		if($params['CronogramaBitacoraSearch']['id_tematica_bitacora_1']){	
			$cond.= " AND cbn1.nivel = 1 AND cbn1.id_tematica_bitacora = '".$params['CronogramaBitacoraSearch']['id_tematica_bitacora_1']."'";
		}
		
		if($params['CronogramaBitacoraSearch']['id_tematica_bitacora_2']){
			$cond.= " AND cbn2.nivel = 2 AND cbn2.id_tematica_bitacora = '".$params['CronogramaBitacoraSearch']['id_tematica_bitacora_2']."'";
		}
		
		if($params['CronogramaBitacoraSearch']['id_tematica_bitacora_3']){
			$cond.= " AND cbn3.nivel = 3 AND cbn3.id_tematica_bitacora = '".$params['CronogramaBitacoraSearch']['id_tematica_bitacora_3']."'";
		}

		$query = (new Query())
		->SELECT([
			'id_cronograma_bitacora' => 'crobit.id_cronograma_bitacora',
			'id_modo_deteccion' => 'crobit.id_modo_deteccion',
			'id_subproceso' => 'crobit.id_subproceso',
			'actividad' => "UPPER(crobit.actividad)",
			'numero_criticidad' => "crobit.numero_criticidad",
			'id_tematica_bitacora_1' => "cbn1.id_tematica_bitacora",
			'id_tematica_bitacora_2' => "cbn2.id_tematica_bitacora",
			'id_tematica_bitacora_3' => "cbn3.id_tematica_bitacora",
			'porcentaje_avance' => "crobit.porcentaje_avance",
			'id_prioridad' => "crobit.id_prioridad",
			'estado' => "crobit.estado",
			'fecha_inicio' => "crobit.fecha_inicio",
			'fecha_terminacion_inicial' => "crobit.fecha_terminacion_inicial",
			'fecha_terminacion' => "crobit.fecha_terminacion",
			'responsable_principal' => "crobit.responsable_principal",
			'entregable' => "UPPER(crobit.entregable)",
			'observacion' => "UPPER(crobit.observacion)",
			'cronograma_bitacora_padre_id' => 'crobit.cronograma_bitacora_padre_id',
			'id_causa_basica' => 'crobit.id_causa_basica',
			'id_area' => 'subare.id_area',
		])
		->FROM('cronograma_bitacora AS crobit')
		->JOIN('LEFT JOIN', 'cronograma_bitacora_nivel AS cbn1', 'cbn1.id_cronograma_bitacora = crobit.id_cronograma_bitacora AND cbn1.nivel=1')
		->JOIN('LEFT JOIN', 'cronograma_bitacora_nivel AS cbn2', 'cbn2.id_cronograma_bitacora = crobit.id_cronograma_bitacora AND cbn2.nivel=2')
		->JOIN('LEFT JOIN', 'cronograma_bitacora_nivel AS cbn3', 'cbn3.id_cronograma_bitacora = crobit.id_cronograma_bitacora AND cbn3.nivel=3')
		->JOIN('LEFT JOIN', 'subproceso_area AS subare', 'subare.id_subproceso = crobit.id_subproceso AND subare.activate=1')
		->WHERE($cond);
	
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_cronograma_bitacora' => [
						'asc' => ['id_cronograma_bitacora' => SORT_ASC,],
						'desc' => ['id_cronograma_bitacora' => SORT_DESC,],
					],
					'id_modo_deteccion' => [
						'asc' => ['id_modo_deteccion' => SORT_ASC,],
						'desc' => ['id_modo_deteccion' => SORT_DESC,],
					],
					'id_area' => [
						'asc' => ['id_area' => SORT_ASC,],
						'desc' => ['id_area' => SORT_DESC,],
					],
					'id_subproceso' => [
						'asc' => ['id_subproceso' => SORT_ASC,],
						'desc' => ['id_subproceso' => SORT_DESC,],
					],
					'actividad' => [
						'asc' => ['actividad' => SORT_ASC,],
						'desc' => ['actividad' => SORT_DESC,],
					],
					'numero_criticidad' => [
						'asc' => ['numero_criticidad' => SORT_ASC,],
						'desc' => ['numero_criticidad' => SORT_DESC,],
					],
					'id_tematica_bitacora_1' => [
						'asc' => ['id_tematica_bitacora_1' => SORT_ASC,],
						'desc' => ['id_tematica_bitacora_1' => SORT_DESC,],
					],
					'id_tematica_bitacora_2' => [
						'asc' => ['id_tematica_bitacora_2' => SORT_ASC,],
						'desc' => ['id_tematica_bitacora_2' => SORT_DESC,],
					],
					'id_tematica_bitacora_3' => [
						'asc' => ['id_tematica_bitacora_3' => SORT_ASC,],
						'desc' => ['id_tematica_bitacora_3' => SORT_DESC,],
					],
					'porcentaje_avance' => [
						'asc' => ['porcentaje_avance' => SORT_ASC,],
						'desc' => ['porcentaje_avance' => SORT_DESC,],
					],
					'id_prioridad' => [
						'asc' => ['id_prioridad' => SORT_ASC,],
						'desc' => ['id_prioridad' => SORT_DESC,],
					],
					'estado' => [
						'asc' => ['estado' => SORT_ASC,],
						'desc' => ['estado' => SORT_DESC,],
					],
					'fecha_inicio' => [
						'asc' => ['fecha_inicio' => SORT_ASC,],
						'desc' => ['fecha_inicio' => SORT_DESC,],
					],
					'fecha_terminacion_inicial' => [
						'asc' => ['fecha_terminacion_inicial' => SORT_ASC,],
						'desc' => ['fecha_terminacion_inicial' => SORT_DESC,],
					],
					'fecha_terminacion' => [
						'asc' => ['fecha_terminacion' => SORT_ASC,],
						'desc' => ['fecha_terminacion' => SORT_DESC,],
					],
					'responsable_principal' => [
						'asc' => ['responsable_principal' => SORT_ASC,],
						'desc' => ['responsable_principal' => SORT_DESC,],
					],
					'entregable' => [
						'asc' => ['entregable' => SORT_ASC,],
						'desc' => ['entregable' => SORT_DESC,],
					],
					'observacion' => [
						'asc' => ['observacion' => SORT_ASC,],
						'desc' => ['observacion' => SORT_DESC,],
					],
					'cronograma_bitacora_padre_id' => [
						'asc' => ['cronograma_bitacora_padre_id' => SORT_ASC,],
						'desc' => ['cronograma_bitacora_padre_id' => SORT_DESC,],
					],
					'id_causa_basica' => [
						'asc' => ['id_causa_basica' => SORT_ASC,],
						'desc' => ['id_causa_basica' => SORT_DESC,],
					],
				],
			],
			'pagination' => [
				// this $params['pagesize'] is an id of dropdown list that we set in view file
				'pagesize' => (isset($params['pagesize']) ? $params['pagesize'] :  '10'),
			],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'crobit.id_cronograma_bitacora' => $this->id_cronograma_bitacora,
            'crobit.id_modo_deteccion' => $this->id_modo_deteccion,
            'subare.id_area' => $this->id_area,
            'crobit.id_subproceso' => $this->id_subproceso,
            'crobit.id_causa_basica' => $this->id_causa_basica,
            'crobit.numero_criticidad' => $this->numero_criticidad,
            // 'id_tematica_bitacora' => $this->id_tematica_bitacora_1,
            // 'id_tematica_bitacora' => $this->id_tematica_bitacora_2,
            // 'id_tematica_bitacora' => $this->id_tematica_bitacora_3,
			'crobit.porcentaje_avance' => $this->porcentaje_avance,
			'crobit.responsable_principal' => $this->responsable_principal,
			'crobit.activate' => $this->activate,
            'crobit.fecha_inicio' => $this->fecha_inicio,
            'crobit.fecha_terminacion_inicial' => $this->fecha_terminacion_inicial,
            'crobit.fecha_terminacion' => $this->fecha_terminacion,
            'crobit.cronograma_bitacora_padre_id' => $this->cronograma_bitacora_padre_id,
        ]);

        $query->andFilterWhere(['like', 'crobit.actividad', trim($this->actividad)]);
        $query->andFilterWhere(['like', 'crobit.estado', trim($this->estado)]);
        $query->andFilterWhere(['like', 'crobit.entregable', trim($this->entregable)]);
		$query->andFilterWhere(['like', 'crobit.observacion', trim($this->observacion)]);

        return $dataProvider;
    }

    public function estadisticaIndicadorBitacora(){
        $query = "
            SELECT estado, count(estado) AS cant 
            FROM cronograma_bitacora 
            WHERE activate = 1 AND id_version_pesv = ".Yii::$app->user->identity->id_version_pesv."
            GROUP BY estado
        ";
        return $result = Yii::$app->db->createCommand($query)->queryAll();
    }
}
