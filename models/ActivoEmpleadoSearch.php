<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Activo;
use yii\db\Query;

/**
 * ActivoEmpleadoSearch represents the model behind the search form of `app\models\Activo`.
 */
class ActivoEmpleadoSearch extends Activo
{
	public $cargo;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_activo', 'valor_variable_horas', 'valor_variable_kms', 'unidad_medida_capacidad_id', 'cilindrada', 'usuario_id', 'activate', 'id_criticidad', 'id_tipo_servicio', 'id_version_pesv', 'id_prioridad', 'id_tipo_activo', 'rotacion', 'id_empleado', 'id_parte', 'activo_padre_id', 'id_ubicacion', 'id_modelo', 'id_modo_operacional', 'unidad_medida_medida_id', 'unidad_medida_peso_id', 'numero_orden_compra'], 'integer'],
            [['codigo', 'codigo_alterno', 'placa', 'foto', 'nombre', 'Serie_VIN', 'cargo', 'marca', 'fecha_inicio_operacion', 'potencia', 'color', 'identificacion_propietario', 'nombre_propietario', 'identificacion_empresa_afilliacion', 'nombre_empresa_afilliacion', 'fecha_creacion', 'linea1', 'linea2', 'linea3', 'fronteras', 'interfaces', 'codigo_padre_id', 'placa_padre_id', 'fecha_solicitud', 'fecha_llegada', 'fecha_desincorporacion', 'id_motivo_desincorporacion', 'responsable_desincorporacion', 'manera_desincorporacion', 'fecha_valor_actual'], 'safe'],
            [['valor_capacidad', 'ied_variable_horas', 'ied_variable_kms', 'alto', 'ancho', 'largo', 'valor_peso', 'valor_compra', 'valor_actual'], 'number'],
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
		$cond_activo = null;
		if(isset($params['activo.activate'])){
			$cond_activo = 'AND activo.activate = '.$params['activo.activate'];
		}

        $query = Activo::find()
			->select('activo.id_empleado, activo.codigo, activo.nombre, activo.activate')
			->innerJoin('empleado', 'empleado.id_empleado = activo.id_empleado')
			->innerJoin('empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
			->innerJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo')
		->where("id_tipo_activo=0 $cond_activo");

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
				'attributes' => [
					'codigo' => [
						'asc' => ['activo.codigo' => SORT_ASC,],
						'desc' => ['activo.codigo' => SORT_DESC,],
					],
					'nombre' => [
						'asc' => ['activo.nombre' => SORT_ASC,],
						'desc' => ['activo.nombre' => SORT_DESC,],
					],
					'cargo' => [
						'asc' => ['cargo.nombre' => SORT_ASC,],
						'desc' => ['cargo.nombre' => SORT_DESC,],
					],
				],
				'defaultOrder' => [
					'nombre' => SORT_ASC,
				],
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
            'id_activo' => $this->id_activo,
            'valor_variable_horas' => $this->valor_variable_horas,
            'valor_variable_kms' => $this->valor_variable_kms,
            'fecha_inicio_operacion' => $this->fecha_inicio_operacion,
            'unidad_medida_capacidad_id' => $this->unidad_medida_capacidad_id,
            'valor_capacidad' => $this->valor_capacidad,
            'cilindrada' => $this->cilindrada,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'id_criticidad' => $this->id_criticidad,
            'id_tipo_servicio' => $this->id_tipo_servicio,
            'id_version_pesv' => $this->id_version_pesv,
            'id_prioridad' => $this->id_prioridad,
            'id_tipo_activo' => $this->id_tipo_activo,
            'rotacion' => $this->rotacion,
            'id_empleado' => $this->id_empleado,
            'ied_variable_horas' => $this->ied_variable_horas,
            'ied_variable_kms' => $this->ied_variable_kms,
            'id_parte' => $this->id_parte,
            'activo_padre_id' => $this->activo_padre_id,
            'id_ubicacion' => $this->id_ubicacion,
            'id_modelo' => $this->id_modelo,
            'id_modo_operacional' => $this->id_modo_operacional,
            'unidad_medida_medida_id' => $this->unidad_medida_medida_id,
            'alto' => $this->alto,
            'ancho' => $this->ancho,
            'largo' => $this->largo,
            'unidad_medida_peso_id' => $this->unidad_medida_peso_id,
            'valor_peso' => $this->valor_peso,
            'numero_orden_compra' => $this->numero_orden_compra,
            'fecha_solicitud' => $this->fecha_solicitud,
            'fecha_llegada' => $this->fecha_llegada,
            'valor_compra' => $this->valor_compra,
            'fecha_desincorporacion' => $this->fecha_desincorporacion,
            'fecha_valor_actual' => $this->fecha_valor_actual,
            'valor_actual' => $this->valor_actual,
            'activo.activate' => $this->activate,
        ]);

        $query->andFilterWhere(['like', 'empleado.codigo', $this->codigo])
            ->andFilterWhere(['like', 'codigo_alterno', $this->codigo_alterno])
            ->andFilterWhere(['like', 'placa', $this->placa])
            ->andFilterWhere(['like', 'foto', $this->foto])
            ->andFilterWhere(['like', 'empleado.nombre', $this->nombre])
            ->andFilterWhere(['like', 'Serie_VIN', $this->Serie_VIN])
            ->andFilterWhere(['like', 'cargo.nombre', $this->cargo])
            ->andFilterWhere(['like', 'marca', $this->marca])
            ->andFilterWhere(['like', 'potencia', $this->potencia])
            ->andFilterWhere(['like', 'color', $this->color])
            ->andFilterWhere(['like', 'identificacion_propietario', $this->identificacion_propietario])
            ->andFilterWhere(['like', 'nombre_propietario', $this->nombre_propietario])
            ->andFilterWhere(['like', 'identificacion_empresa_afilliacion', $this->identificacion_empresa_afilliacion])
            ->andFilterWhere(['like', 'nombre_empresa_afilliacion', $this->nombre_empresa_afilliacion])
            ->andFilterWhere(['like', 'linea1', $this->linea1])
            ->andFilterWhere(['like', 'linea2', $this->linea2])
            ->andFilterWhere(['like', 'linea3', $this->linea3])
            ->andFilterWhere(['like', 'fronteras', $this->fronteras])
            ->andFilterWhere(['like', 'interfaces', $this->interfaces])
            ->andFilterWhere(['like', 'codigo_padre_id', $this->codigo_padre_id])
            ->andFilterWhere(['like', 'placa_padre_id', $this->placa_padre_id])
            ->andFilterWhere(['like', 'id_motivo_desincorporacion', $this->id_motivo_desincorporacion])
            ->andFilterWhere(['like', 'responsable_desincorporacion', $this->responsable_desincorporacion])
            ->andFilterWhere(['like', 'manera_desincorporacion', $this->manera_desincorporacion]);

        return $dataProvider;
    }

    public function conductores($id_activo=null){
        $cond_activo = ' AND emp_act.id_activo = -1';
        if(isset($id_activo) && !empty($id_activo)){
            $cond_activo = ' AND emp_act.id_activo = '.$id_activo;
        }

        $query = (new Query())
            ->select([
                'id_empleado' => 'emp.id_empleado',
                'nombre' => "emp.nombre",
                'apellido' => 'emp.apellido',
                'asignado' => "(CASE WHEN emp_act.id_activo IS NOT NULL THEN 1 ELSE 0 END)",
                'actividad' => 'emp_act.actividad',
                'estado' => 'emp_act.activate',
            ])
            ->from('empleado AS emp')
			->join('INNER JOIN','usuario_empleado AS usu_emp','usu_emp.id_empleado = emp.id_empleado')
            ->join('INNER JOIN','empleado_cargo AS emp_car','emp_car.id_empleado = emp.id_empleado')
            ->join('LEFT JOIN', 'empleado_activo AS emp_act', 'emp_act.id_empleado = emp.id_empleado '.$cond_activo.' AND emp_act.activate = 1')
            ->andFilterWhere(['=', 'emp.activate', 1])
            ->andFilterWhere(['=', 'emp.id_empresa', Yii::$app->user->identity->id_empresa])
            ->orderBy('emp.apellido, emp.nombre');
        $array_conductor = [];//echo "<pre>";print_r($query->all());
        foreach ($query->all() as $key => $value) {
            $array_conductor[$value['id_empleado']]['nombre'] =  $value['nombre'].' '.$value['apellido'];
            $array_conductor[$value['id_empleado']]['asignacion'] = $value['asignado'];
			
            if($value['estado'] == 1 && $value['asignado'] == 1)
                $array_conductor[$value['id_empleado']][$value['actividad']][] = $value['id_empleado'];
        }
        // echo "<pre>";print_r($array_conductor);die;
        return $array_conductor;
    }

    public function vencimientos($dias_anticipacion = null){
        $cond_anticipacion = '';$cond_anticipacion1 = '';
        if(isset($dias_anticipacion)){
            $cond_anticipacion = 'AND date_add(doc.fecha_vencimiento, INTERVAL -'.$dias_anticipacion .' DAY) <= CURRENT_DATE()';
            $cond_anticipacion1 = 'AND date_add(ultimo.fecha_vencimiento, INTERVAL -'.$dias_anticipacion .' DAY) <= CURRENT_DATE()';
		}

        $query = (new Query())
            ->select([
                'codigo' => 'act.codigo',
                'placa' => 'act.placa',
                'nombre' => "act.nombre",
                'tipo_activo' => 'tip_act.nombre',
                'clase_documento' => "(CASE 
					WHEN tipo = 1 THEN 'Tarjeta propiedad' 
					WHEN tipo = 2 THEN 'Tarjeta operación' 
					WHEN tipo = 3 THEN 'Revisión tecnomácanica' 
					WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
					WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
					WHEN tipo = 6 THEN 'Seguro Contractual'
					WHEN tipo = 7 THEN 'Seguro Extracontractual'
                 END)",
                'descripcion' => "(CASE 
					WHEN tipo = 1 THEN 'Tarjeta propiedad' 
					WHEN tipo = 2 THEN 'Tarjeta operación' 
					WHEN tipo = 3 THEN 'Revisión tecnomácanica' 
					WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
					WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
					WHEN tipo = 6 THEN 'Seguro Contractual'
					WHEN tipo = 7 THEN 'Seguro Extracontractual'
                 END)",
                'fecha_vencimiento' => 'doc.fecha_vencimiento',
                'alerta' =>  "CASE WHEN date_add(doc.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
                WHEN date_add(doc.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
                WHEN date_add(doc.fecha_vencimiento, INTERVAL -15 DAY) <= CURRENT_DATE() THEN 'yellow'
                END",
            ])
            ->from('activo AS act')
            ->join('INNER JOIN','tipo_activo AS tip_act','tip_act.id_tipo_activo = `act`.id_tipo_activo')
            ->join('INNER JOIN', 'documento AS doc', 'doc.id_activo = act.id_activo AND doc.activate = 1 AND tipo IN (1,2,3,4,5,6,7,0) '.$cond_anticipacion)
            ->andFilterWhere(['=', 'act.activate', 1])
            ->andFilterWhere(['=', 'act.id_version_pesv', Yii::$app->user->identity->id_version_pesv])
            ->orderBy('doc.fecha_vencimiento');
		$result = $query->all();
		
		$query = "
			SELECT 
				ultimo.codigo,
				ultimo.placa,
				ultimo.nombre,
				ultimo.tipo_activo,
				ultimo.documento AS clase_activo,
				documento.descripcion,
				ultimo.fecha_vencimiento,
				CASE WHEN date_add(ultimo.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
				WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
				WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -15 DAY) <= CURRENT_DATE() THEN 'yellow'
				END AS alerta
			FROM (
				SELECT 
					act.id_activo,  
					act.codigo ,
					act.placa,
					act.nombre,  
					tip_act.nombre AS tipo_activo, 
					clase_documento.id_clase_documento,
					clase_documento.nombre AS documento,
					MAX(doc.fecha_vencimiento) AS fecha_vencimiento
				FROM activo AS act 
				INNER JOIN documento AS doc ON doc.id_activo = act.id_activo AND doc.activate = 1 AND tipo IN (9) AND doc.fecha_vencimiento IS NOT NULL
				INNER JOIN tipo_activo AS tip_act ON tip_act.id_tipo_activo = act.id_tipo_activo 
				LEFT JOIN clase_documento ON clase_documento.id_clase_documento = doc.id_clase_documento
				WHERE (act.activate = 1) AND (act.id_version_pesv = '". Yii::$app->user->identity->id_version_pesv."')
				GROUP BY 1,2,3,4,5,6,7
			) AS ultimo
			INNER JOIN documento ON documento.tipo = 9 AND ultimo.id_activo = documento.id_activo AND ultimo.id_clase_documento = documento.id_clase_documento 
			  AND ultimo.fecha_vencimiento = documento.fecha_vencimiento
			WHERE 1=1 $cond_anticipacion1
		";
		$result1 = Yii::$app->db->createCommand($query)->queryAll();
		$resultado = array_merge($result, $result1);
		return $resultado;
    }

    public function reportes(){
        $query = "
            SELECT 
                act.id_activo,  
                act.codigo ,
                act.placa,
                act.nombre,  
                tip_act.nombre AS tipo_activo,  
                (CASE 
                    WHEN tipo = 1 THEN 'Tarjeta propiedad' 
                    WHEN tipo = 2 THEN 'Tarjeta operación' 
                    WHEN tipo = 3 THEN 'Revisión tecnomácanica' 
                    WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
                    WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
                    WHEN tipo = 6 THEN 'Seguro Contractual'
                    WHEN tipo = 7 THEN 'Seguro Extracontractual' 
                    WHEN clase_documento.nombre THEN clase_documento.nombre
                    ELSE doc.descripcion
                    END
                ) AS clase_documento ,
                (CASE 
                    WHEN tipo = 1 THEN 'Tarjeta propiedad' 
                    WHEN tipo = 2 THEN 'Tarjeta operación' 
                    WHEN tipo = 3 THEN 'Revisión tecnomácanica' 
                    WHEN tipo = 4 THEN 'Seguro Obligatorio Accidentes de Tránsito(SOAT)'
                    WHEN tipo = 5 THEN 'Seguro Todo Riesgo'
                    WHEN tipo = 6 THEN 'Seguro Contractual'
                    WHEN tipo = 7 THEN 'Seguro Extracontractual'
                    ELSE doc.descripcion
                    END
                ) AS descripcion ,
                doc.fecha_vencimiento AS fecha_vencimiento

            FROM activo AS act 
            INNER JOIN documento AS doc ON doc.id_activo = act.id_activo AND doc.activate = 1
            INNER JOIN tipo_activo AS tip_act ON tip_act.id_tipo_activo = act.id_tipo_activo 
            LEFT JOIN clase_documento ON clase_documento.id_clase_documento = doc.id_clase_documento
            WHERE (act.activate = 1) AND (act.id_version_pesv = '". Yii::$app->user->identity->id_version_pesv."')
        ";

        $resultado = Yii::$app->db->createCommand($query)->queryAll();
        // echo "<pre>2 ";print_r($result);die;

        return $resultado;
    }
}
