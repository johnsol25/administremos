<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\AccidentesIncidentes;
use yii\db\Query;

/**
 * AccidentesIncidentesSearch represents the model behind the search form of `app\models\AccidentesIncidentes`.
 */
class AccidentesIncidentesSearch extends AccidentesIncidentes
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_accidentes_incidentes', 'tipo_reporte', 'danos_activo', 'cotizacion_reparacion', 'activo_reparado', 'id_lugar_operacion', 'id_sintoma', 'nro_informe_policial', 'id_bitacora_operacional', 'id_accion', 'id_area', 'id_subproceso', 'id_cargo', 'id_procedimiento_aplicado_accidente', 'atencion_juridica', 'id_empleado_reporta', 'id_empleado_promotor_vial', 'id_empleado_auxiliar_integracion', 'operador_habitual_ruta', 'usuario_id', 'activate', 'gravedad_accidente', 'gravedad_accidente_empleado', 'tiempo_incapacidad', 'nro_ipat'], 'integer'],
            [['id_empleado', 'id_activo', 'fecha_reporte', 'lugar', 'franja_horario', 'area_trabajo', 'descripcion', 'notas_empleado', 'fecha_creacion', 'key_firebase'], 'safe'],
            [['valor_cotizacion'], 'number'],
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
		// echo "<pre>params ";print_r($params);// die;
		$cond = '1=1';
		if($params['busqueda_avanzada']){
			foreach($params['busqueda_avanzada'] AS $key => $value){
				if($key == 'id_estado_evento' && $value == 3){
					$cond.=" AND $key like '%'";
				}else{
					// digito fecha de inicio y fecha fin
					if($key == 'fecha_inicio' && $value && $params['busqueda_avanzada']['fecha_inicio'] && $params['busqueda_avanzada']['fecha_final']){
						$cond.=" AND CAST(fecha_reporte AS date) BETWEEN '$value' AND '".$params['busqueda_avanzada']['fecha_final']."'";
					}else{
						// digito fecha de inicio y fecha fin no tomar en cuenta nuevamente por que ya se tomo en la fecha de inicio 
						if(!($params['busqueda_avanzada']['fecha_inicio'] && $params['busqueda_avanzada']['fecha_final'])){
							if($key == 'fecha_inicio' || $key == 'fecha_final'){
								$key = 'CAST(fecha_reporte AS date)';
							}

							$cond.=" AND $key = '$value'";
						}
					}
				}
			}
		}

        $this->load($params);

        $empleado = "";
        if($this->id_empleado){
            $empleado = $this->id_empleado;
        } 

        $activo = "";
        if($this->id_activo){
            $activo = $this->id_activo;
        } 

        $query = AccidentesIncidentes::find()
			->innerJoin('activo', "activo.id_activo = accidentes_incidentes.id_activo AND (activo.codigo like '%".$activo."%' OR activo.placa like '%".$activo."%' OR activo.nombre like '%".$activo."%')")
            ->innerJoin('empleado', "empleado.id_empleado = accidentes_incidentes.id_empleado AND (empleado.nro_identificacion like '%".$empleado."%' OR empleado.codigo like '%".$empleado."%' OR empleado.nombre like '%".$empleado."%' OR empleado.apellido like '%".$empleado."%')")
            ->leftJoin('cierre_accidente_incidente','cierre_accidente_incidente.id_accidentes_incidentes = accidentes_incidentes.id_accidentes_incidentes AND cierre_accidente_incidente.activate = 1')
			->Where($cond)
			->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv])
            ->andWhere(['accidentes_incidentes.activate' => 1]);
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'accidentes_incidentes.id_accidentes_incidentes' => $this->id_accidentes_incidentes,
            'CAST(fecha_reporte AS date)' => $this->fecha_reporte,
            'tipo_reporte' => $this->tipo_reporte,
            // 'id_empleado' => $this->id_empleado,
            // 'id_activo' => $this->id_activo,
            'danos_activo' => $this->danos_activo,
            'cotizacion_reparacion' => $this->cotizacion_reparacion,
            'valor_cotizacion' => $this->valor_cotizacion,
            'activo_reparado' => $this->activo_reparado,
            'id_lugar_operacion' => $this->id_lugar_operacion,
            'id_sintoma' => $this->id_sintoma,
            'nro_informe_policial' => $this->nro_informe_policial,
            'id_bitacora_operacional' => $this->id_bitacora_operacional,
            'id_accion' => $this->id_accion,
            'id_area' => $this->id_area,
            'id_subproceso' => $this->id_subproceso,
            'id_cargo' => $this->id_cargo,
            'id_procedimiento_aplicado_accidente' => $this->id_procedimiento_aplicado_accidente,
            'atencion_juridica' => $this->atencion_juridica,
            'id_empleado_reporta' => $this->id_empleado_reporta,
            'id_empleado_promotor_vial' => $this->id_empleado_promotor_vial,
            'id_empleado_auxiliar_integracion' => $this->id_empleado_auxiliar_integracion,
            'operador_habitual_ruta' => $this->operador_habitual_ruta,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'activate' => $this->activate,
            'gravedad_accidente' => $this->gravedad_accidente,
            'gravedad_accidente_empleado' => $this->gravedad_accidente_empleado,
            'tiempo_incapacidad' => $this->tiempo_incapacidad,
            'nro_ipat' => $this->nro_ipat,
        ]);

        $query->andFilterWhere(['like', 'lugar', $this->lugar])
            ->andFilterWhere(['like', 'franja_horario', $this->franja_horario])
            ->andFilterWhere(['like', 'area_trabajo', $this->area_trabajo])
            ->andFilterWhere(['like', 'descripcion', $this->descripcion])
            ->andFilterWhere(['like', 'notas_empleado', $this->notas_empleado])
            ->andFilterWhere(['like', 'key_firebase', $this->key_firebase]);

        return $dataProvider;
    }

    function datosReporte($id_reporte){
        $query = (new Query())
            ->select([
                'id_accidentes_incidentes' => 'acc_inc.id_accidentes_incidentes',
                'fecha_reporte' => 'acc_inc.fecha_reporte',
                'lugar' => 'acc_inc.lugar',
                'tipo_reporte' => 'acc_inc.tipo_reporte',
                'empleado' => "CONCAT(emp.nombre,' ',emp.apellido)",
                'vehiculo' => "CONCAT(act.codigo,' - ',act.nombre)",
                'causa' => 'opc.nombre',
                'clase_accidente' => 'acc_inc.clase_accidente',
                'gravedad_accidente' => 'acc_inc.gravedad_accidente',
                'descripcion' => 'acc_inc.descripcion',
                'marca' => 'veh_ter.marca',
                'placa' => 'veh_ter.placa',
                'nombre_aseguradora' => 'veh_ter.nombre_aseguradora',
                'testigo' => 'tes.nombre',
                'telefono' => 'tes.telefono',
                'direccion' => 'tes.direccion',
                'documento' => 'doc.nombre',
                'id_soporte_accidentes_incidentes' => 'sop.id_soporte_accidentes_incidentes',
                'soporte' => 'sop.nombre',
            ])
            ->from('accidentes_incidentes AS acc_inc')
            ->join('INNER JOIN', 'empleado AS emp', 'acc_inc.id_empleado = emp.id_empleado')
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = acc_inc.id_activo')
            ->join('LEFT JOIN', 'vehiculo_tercero AS veh_ter', 'veh_ter.id_accidentes_incidentes = acc_inc.id_accidentes_incidentes AND veh_ter.activate = 1')
            ->join('LEFT JOIN', 'testigo AS tes', 'tes.id_accidentes_incidentes = acc_inc.id_accidentes_incidentes AND tes.activate = 1')
            ->join('LEFT JOIN', 'documento AS doc', 'doc.id_accidentes_incidentes = acc_inc.id_accidentes_incidentes AND doc.activate = 1')
            ->join('LEFT JOIN', 'soporte_accidentes_incidentes AS sop', 'sop.id_accidentes_incidentes = acc_inc.id_accidentes_incidentes AND sop.activate = 1')
            ->andFilterWhere(['=', 'acc_inc.id_accidentes_incidentes', $id_reporte])
            ->andFilterWhere(['=', 'acc_inc.activate', 1]);
        $data = $query->all();
        // echo "<pre>";print_r($data);die;
        $array_data = [];$array_data_tercero = [];$array_data_testigo = [];$array_data_documento = [];$array_data_soporte = [];
        foreach ($data as $key => $value) {
            $array_data[$value['id_accidentes_incidentes']] = [
                'fecha_reporte' => $value['fecha_reporte'],
                'lugar' => $value['lugar'],
                'tipo_reporte' => $value['tipo_reporte'],
                'empleado' => $value['empleado'],
                'vehiculo' => $value['vehiculo'],
                'causa' => $value['causa'],
                'clase_accidente' => $value['clase_accidente'],
                'gravedad_accidente' => $value['gravedad_accidente'],
                'descripcion' => $value['descripcion'],
            ];

            $array_data_tercero[$value['id_accidentes_incidentes']][$value['placa']] = [];
            if($value['marca']){
                $array_data_tercero[$value['id_accidentes_incidentes']][$value['placa']] = [
                    'marca' => $value['marca'],
                    'placa' => $value['placa'],
                    'nombre_aseguradora' => $value['nombre_aseguradora'],
                ];
            }

            $array_data_testigo[$value['id_accidentes_incidentes']][$value['testigo']] = [];
            if($value['testigo']){
                $array_data_testigo[$value['id_accidentes_incidentes']][$value['testigo']] = [
                    'testigo' => $value['testigo'],
                    'telefono' => $value['telefono'],
                    'direccion' => $value['direccion'],
                ];
            }

            $array_data_documento[$value['id_accidentes_incidentes']][$value['documento']] = [];
            if($value['documento']){
                $array_data_documento[$value['id_accidentes_incidentes']][$value['documento']] = [
                    'documento' => $value['documento'],
                ];
            }

            $array_data_soporte[$value['id_accidentes_incidentes']][$value['id_soporte_accidentes_incidentes']] = [];
            if($value['id_soporte_accidentes_incidentes']){
                $array_data_soporte[$value['id_accidentes_incidentes']][$value['id_soporte_accidentes_incidentes']] = [
                    'soporte' => $value['soporte'],
                ];
            }
        } 

        foreach ($array_data as $key => $value) {//print_r($array_data_tercero);
            if(isset($array_data_tercero[$key]))
                array_push($array_data[$key], $array_data_tercero[$key]);

            if(isset($array_data_testigo[$key]))
                array_push($array_data[$key], $array_data_testigo[$key]);

            if(isset($array_data_documento[$key]))
                array_push($array_data[$key], $array_data_documento[$key]);

            if(isset($array_data_soporte[$key]))
                array_push($array_data[$key], $array_data_soporte[$key]);
        }
        // ECHO "<PRE>";print_r($array_data);die;
        return $array_data;
    }

    function indicador(){
        $query = (new Query())
            ->select([
                'mes_reporte' => "CONCAT(year(acc_inc.fecha_reporte),'-',(CASE WHEN month(acc_inc.fecha_reporte) <10 THEN CONCAT('0',month(acc_inc.fecha_reporte)) ELSE month(acc_inc.fecha_reporte) END))",
                'tipo' => "(CASE WHEN acc_inc.tipo_reporte = 1 THEN 'Accidente' ELSE 'Incidente' END)",
                'cantidad' => 'COUNT(acc_inc.tipo_reporte)',
            ])
            ->from('accidentes_incidentes AS acc_inc')
            ->join('INNER JOIN', 'activo AS act', 'acc_inc.id_activo = act.id_activo AND act.activate= 1 AND act.id_version_pesv = '.Yii::$app->user->identity->id_version_pesv)
            ->andFilterWhere(['=', 'acc_inc.activate', 1])
            ->groupBy('mes_reporte, tipo');
        $data = $query->all();
        $array = [];
        foreach($data As $value){
            $array[0]['periodo'][$value['mes_reporte']][$value['tipo']] = $value['cantidad'];
        }//echo"<pre>";print_r($array);die;
        return $array;
    }
}
