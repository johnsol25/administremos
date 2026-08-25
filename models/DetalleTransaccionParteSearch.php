<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\DetalleTransaccionParte;
use yii\db\Query;

/**
 * DetalleTransaccionParteSearch represents the model behind the search form of `app\models\DetalleTransaccionParte`.
 */
class DetalleTransaccionParteSearch extends DetalleTransaccionParte
{
	public $codigo_documento;
	public $activo;
	public $documento_padre;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_detalle_transaccion_parte', 'id_tipo_transaccion', 'motivo_id', 'orden_trabajo_id', 'prioridad_id', 'activo_id', 'proveedor_id', 'detalle_transaccion_parte_padre_id', 'empresa_transportadora', 'num_interno_vehiculo_transporta', 'usuario_recibe_id', 'usuario_revisa_aprueba_id', 'usuario_id', 'activate'], 'integer'],
            [['codigo_doc', 'consecutivo_alterno', 'fecha_transaccion', 'fecha_requerido', 'responsable_id', 'observacion_transaccion', 'placa_vehiculo_transporta', 'conductor_transportador', 'fecha_creacion','codigo_documento', 'orden_trabajo_id', 'id_estado_documento_transaccion', 'activo', 'documento_padre', 'aprobacion_documento'], 'safe'],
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
		// Si parametro viene desde el formulario de busqueda
		if($params['DetalleTransaccionParteSearch']['id_activo']){
			$activo = Activo::find()
				->where("id_activo=:id_activo", [ ":id_activo" => $params['DetalleTransaccionParteSearch']['id_activo']])
			->One();
			$params['DetalleTransaccionParteSearch']['activo'] = $activo->attributes['codigo'];
		}

		$query = (new Query())
		->SELECT([
			'id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte',
			'codigo_documento' => 'codigo_doc',
			'fecha_transaccion' => "cast(fecha_transaccion as date)",
			'activo' => 'activo.nombre',
			'orden_trabajo_id' => 'orden_trabajo_id',
			'observacion_transaccion' => 'observacion_transaccion',
			'id_estado_documento_transaccion' => 'id_estado_documento_transaccion',
			'consecutivo_alterno' => 'consecutivo_alterno',
			'documento_padre' => "(select dtp.codigo_doc from detalle_transaccion_parte as dtp where dtp.id_detalle_transaccion_parte = detalle_transaccion_parte.detalle_transaccion_parte_padre_id)",
			'aprobacion_documento' => 'aprobacion_documento',
		])
		->FROM('detalle_transaccion_parte')
		->JOIN('LEFT JOIN', 'activo', 'activo.id_activo = activo_id')
		->groupBy('id_detalle_transaccion_parte');

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_detalle_transaccion_parte' => [
						'asc' => ['id_detalle_transaccion_parte' => SORT_ASC,],
						'desc' => ['id_detalle_transaccion_parte' => SORT_DESC,],
					],
					'codigo_documento' => [
						'asc' => ['codigo_documento' => SORT_ASC,],
						'desc' => ['codigo_documento' => SORT_DESC,],
					],
					'fecha_transaccion' => [
						'asc' => ['fecha_transaccion' => SORT_ASC,],
						'desc' => ['fecha_transaccion' => SORT_DESC,],
					],
					'activo' => [
						'asc' => ['activo' => SORT_ASC,],
						'desc' => ['activo' => SORT_DESC,],
					],
					'orden_trabajo_id' => [
						'asc' => ['orden_trabajo_id' => SORT_ASC,],
						'desc' => ['orden_trabajo_id' => SORT_DESC,],
					],
					'observacion_transaccion' => [
						'asc' => ['observacion_transaccion' => SORT_ASC,],
						'desc' => ['observacion_transaccion' => SORT_DESC,],
					],
					'id_estado_documento_transaccion' => [
						'asc' => ['id_estado_documento_transaccion' => SORT_ASC,],
						'desc' => ['id_estado_documento_transaccion' => SORT_DESC,],
					],
					'consecutivo_alterno' => [
						'asc' => ['consecutivo_alterno' => SORT_ASC,],
						'desc' => ['consecutivo_alterno' => SORT_DESC,],
					],
					'documento_padre' => [
						'asc' => ['documento_padre' => SORT_ASC,],
						'desc' => ['documento_padre' => SORT_DESC,],
					],
					'aprobacion_documento' => [
						'asc' => ['aprobacion_documento' => SORT_ASC,],
						'desc' => ['aprobacion_documento' => SORT_DESC,],
					],
				],
			],
        ]);

        $this->load($params);

        if(!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_detalle_transaccion_parte' => $this->id_detalle_transaccion_parte,
            'id_tipo_transaccion' => $params['id_tipo_transaccion'],
            'orden_trabajo_id' => $this->orden_trabajo_id,
            'fecha_transaccion' => $this->fecha_transaccion,
            'id_estado_documento_transaccion' => $this->id_estado_documento_transaccion,
            'consecutivo_alterno' => $this->consecutivo_alterno,
            'aprobacion_documento' => $this->aprobacion_documento,
        ]);


		if($params['DetalleTransaccionParteSearch']['fecha_inicio'] && $params['DetalleTransaccionParteSearch']['fecha_final']){
			// $query->andFilterWhere(['>=', 'CAST(detalle_transaccion_parte.fecha_transaccion AS date)', $params['DetalletransaccionParteSearch']['fecha_inicio']]);
			// $query->andFilterWhere(['<=', 'CAST(detalle_transaccion_parte.fecha_transaccion AS date)', $params['DetalleTransaccionParteSearch']['fecha_final']]);
			$query->andFilterWhere(['BETWEEN', 'CAST(detalle_transaccion_parte.fecha_transaccion AS date)', $params['DetalleTransaccionParteSearch']['fecha_inicio'], $params['DetalleTransaccionParteSearch']['fecha_final']]);
		}else{
			if($params['DetalleTransaccionParteSearch']['fecha_inicio'] && !$params['DetalleTransaccionParteSearch']['fecha_final']){
				$params['DetalletransaccionParteSearch']['fecha_transaccion'] = $params['DetalleTransaccionParteSearch']['fecha_inicio'];
				$query->andFilterWhere(['=', 'CAST(detalle_transaccion_parte.fecha_transaccion AS date)', $params['DetalletransaccionParteSearch']['fecha_inicio']]);
			}

			if(!$params['DetalleTransaccionParteSearch']['fecha_inicio'] && $params['DetalleTransaccionParteSearch']['fecha_final']){
				$params['DetalletransaccionParteSearch']['fecha_transaccion'] = $params['DetalletransaccionParteSearch']['fecha_final'];
				$query->andFilterWhere(['=', 'CAST(detalle_transaccion_parte.fecha_transaccion AS date)', $params['DetalletransaccionParteSearch']['fecha_final']]);
			}
		}


        $query->andFilterWhere(['like', 'codigo_doc', trim($this->codigo_documento)]);
        $query->andFilterWhere(['like', 'activo.codigo', trim($this->activo)]);
		$query->andFilterWhere(['like', 'observacion_transaccion', trim($this->observacion_transaccion)]);

		// Buscar documentos padre
		$d = DetalleTransaccionParte::find()
			->select('id_detalle_transaccion_parte')
			->Where(['like', 'codigo_doc', trim($this->documento_padre)])
		->all();
		$array = [];
		foreach($d AS $data){
			$array[] = $data->id_detalle_transaccion_parte;
		}
		if(trim($this->documento_padre)){
			$query->andFilterWhere(['IN', 'detalle_transaccion_parte_padre_id', $array]);
		}

        return $dataProvider;
    }
}
