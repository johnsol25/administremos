<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\DetalleTransaccion;
use yii\db\Query;

/**
 * DetalleTransaccionSearch represents the model behind the search form of `app\models\DetalleTransaccion`.
 */
class DetalleTransaccionSearch extends DetalleTransaccion
{
	public $codigo_documento;
	public $orden_trabajo;
	public $activo;
	public $estado_control_activos;	
	public $motivo;	
	
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // [['id_detalle_transaccion', 'ubicacion_origen_id', 'ubicacion_destino_id', 'bodega_origen_id', 'bodega_destino_id', 'ubicacion_id', 'usuario_recibe_id', 'usuario_revisa_aprueba_id', 'empresa_transportadora_id', 'proveedor_id', 'detalle_transaccion_padre_id', 'id_tipo_transaccion', 'nro_factura', 'id_estado_control_activos'], 'integer'],
            // [['codigo_doc', 'responsable_id', 'fecha_transaccion', 'fecha_solicitud', 'fecha_requerido', 'observacion_transaccion', 'vehiculo_id', 'conductor_id'], 'safe'],
            [['id_detalle_transaccion', 'estado_control_activos', 'motivo', 'orden_trabajo'], 'integer'],
            [['codigo_documento', 'fecha_transaccion', 'activo', 'observacion_transaccion'], 'string'],
            [['id_detalle_transaccion', 'codigo_documento', 'orden_trabajo', 'fecha_transaccion', 'activo', 'observacion_transaccion'], 'safe'],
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
		if($params['DetalleTransaccionSearch']['id_activo']){
			$activo = Activo::find()
				->where("id_activo=:id_activo", [ ":id_activo" => $params['DetalleTransaccionSearch']['id_activo']])
			->One();
			$params['DetalleTransaccionSearch']['activo'] = $activo->attributes['codigo'];
		}


		$query = (new Query())
		->SELECT([
			'id_detalle_transaccion' => 'detalle_transaccion.id_detalle_transaccion',
			'codigo_documento' => 'detalle_transaccion.codigo_doc',
			'fecha_transaccion' => 'detalle_transaccion.fecha_transaccion',
			'activo' => 'activo.nombre',
			'estado_control_activos' => 'detalle_transaccion.id_estado_control_activos',
			'orden_trabajo' => 'contenido_transaccion.orden_trabajo_id',
			'observacion_transaccion' => 'detalle_transaccion.observacion_transaccion',
			'motivo' => 'contenido_transaccion.motivo_id',
		])
		->FROM('detalle_transaccion')
		->JOIN('INNER JOIN', 'contenido_transaccion', 'detalle_transaccion.id_detalle_transaccion = contenido_transaccion.id_detalle_transaccion 
			AND detalle_transaccion.id_tipo_transaccion = contenido_transaccion.id_tipo_transaccion')
		->JOIN('LEFT JOIN', 'activo', 'activo.id_activo = contenido_transaccion.activo_id')
		// ->WHERE($cond)
		->groupBy('detalle_transaccion.id_detalle_transaccion');

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_detalle_transaccion' => [
						'asc' => ['id_detalle_transaccion' => SORT_ASC,],
						'desc' => ['id_detalle_transaccion' => SORT_DESC,],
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
					'estado_control_activos' => [
						'asc' => ['estado_control_activos' => SORT_ASC,],
						'desc' => ['estado_control_activos' => SORT_DESC,],
					],
					'orden_trabajo' => [
						'asc' => ['orden_trabajo' => SORT_ASC,],
						'desc' => ['orden_trabajo' => SORT_DESC,],
					],
					'motivo' => [
						'asc' => ['motivo' => SORT_ASC,],
						'desc' => ['motivo' => SORT_DESC,],
					],
					'observacion_transaccion' => [
						'asc' => ['observacion_transaccion' => SORT_ASC,],
						'desc' => ['observacion_transaccion' => SORT_DESC,],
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
            'id_detalle_transaccion' => $this->id_detalle_transaccion,
            'detalle_transaccion.id_tipo_transaccion' => $params['id_tipo_transaccion'],
            'orden_trabajo_id' => $this->orden_trabajo,
            'id_estado_control_activos' => $this->estado_control_activos,
            'motivo_id' => $this->motivo,
            'fecha_transaccion' => $this->fecha_transaccion,
        ]);

		if($params['DetalleTransaccionSearch']['fecha_inicio'] && $params['DetalleTransaccionSearch']['fecha_final']){
			$query->andFilterWhere(['>=', 'CAST(detalle_transaccion.fecha_transaccion AS date)', $params['DetalleTransaccionSearch']['fecha_inicio']]);
			$query->andFilterWhere(['<=', 'CAST(detalle_transaccion.fecha_transaccion AS date)', $params['DetalleTransaccionSearch']['fecha_final']]);
		}else{
			if($params['DetalleTransaccionSearch']['fecha_inicio'] && !$params['DetalleTransaccionSearch']['fecha_final']){
				$params['DetalleTransaccionSearch']['fecha_transaccion'] = $params['DetalleTransaccionSearch']['fecha_inicio'];
				$query->andFilterWhere(['>=', 'CAST(detalle_transaccion.fecha_transaccion AS date)', $params['DetalleTransaccionSearch']['fecha_inicio']]);
			}

			if(!$params['DetalleTransaccionSearch']['fecha_inicio'] && $params['DetalleTransaccionSearch']['fecha_final']){
				$params['DetalleTransaccionSearch']['fecha_transaccion'] = $params['DetalleTransaccionSearch']['fecha_final'];
				$query->andFilterWhere(['<=', 'CAST(detalle_transaccion.fecha_transaccion AS date)', $params['DetalleTransaccionSearch']['fecha_final']]);
			}
		}
		
		if($params['DetalleTransaccionSearch']['id_activo']){
			 $query->andFilterWhere(['=', 'activo.id_activo', $params['DetalleTransaccionSearch']['id_activo']]);
		}

        $query->andFilterWhere(['=', 'detalle_transaccion.codigo_doc', trim($this->codigo_documento)]);
        $query->andFilterWhere(['like', 'activo.codigo', trim($this->activo)]);
		$query->andFilterWhere(['like', 'detalle_transaccion.observacion_transaccion', trim($this->observacion_transaccion)]);		

        return $dataProvider;
    }
}
