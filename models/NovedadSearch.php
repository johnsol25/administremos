<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Novedad;
use yii\db\Query;


/**
 * NovedadSearch represents the model behind the search form of `app\models\Novedad`.
 */
class NovedadSearch extends Novedad
{
    /**
     * {@inheritdoc}
     */

    public $valor_desincentivo;
    public $valor_descontado;
    public function rules()
    {
        return [
            [['id_novedad', 'empleado_id', 'clas_conf_rrhh_id', 'usuario_id','valor_desincentivo','valor_descontado', 'activate'], 'integer'],
            [['codigo', 'fecha_inicio', 'fecha_fin', 'observaciones', 'fecha_creacion'], 'safe'],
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
        $cond = '';        
        if(!empty($params['params_busqueda'])){
            foreach ($params['params_busqueda'] as $key => $value) {
                if($key == 'id_clas_conf_rrhh')
                    $key = 'clasificacion_confiabilidad_rrhh.'.$key;
                if($key == 'nombre')
                    $key = 'empleado.'.$key;
                if($key == 'codigo')
                    $key = 'empleado.'.$key;

                if($value && $key != 'fecha_inicio' && $key != 'fecha_fin'){
                    $cond.= $key ." = '".$value."' AND ";
                }
            }
        }

		if(!empty($params['params_busqueda']['fecha_inicio']) && !empty($params['params_busqueda']['fecha_fin']) ){
			$cond.= "novedad.fecha_inicio BETWEEN '".$params['params_busqueda']['fecha_inicio']."' AND '".$params['params_busqueda']['fecha_fin']."'";
		}else{
			if(!empty($params['params_busqueda']['fecha_inicio'])){
				$cond.= "novedad.fecha_inicio >= '".$params['params_busqueda']['fecha_inicio']."'";
			}else{
				if(!empty($params['params_busqueda']['fecha_fin'])){
					$cond.= "novedad.fecha_inicio <= '".$params['params_busqueda']['fecha_fin']."'";
				}
			}
		}

        $cond = TRIM($cond, ' AND ');

        $Cargos = EmpleadoCargo::find()
            ->where("id_empleado=:id_empleado", [":id_empleado" =>Yii::$app->user->identity->empleado_id])
        ->One();

        $query = (new Query())
        ->SELECT([
            'id_novedad' => 'novedad.id_novedad',
            'fecha_inicio' => 'novedad.fecha_inicio',
            'fecha_fin' => 'novedad.fecha_fin',
            'empleado_id' => 'novedad.empleado_id',
            'clas_conf_rrhh_id' => 'novedad.clas_conf_rrhh_id',
            'valor_desincentivo' => 'novedad.valor_desincentivo',
            'valor_descontado' => 'novedad.valor_descontado',
        ])
        ->FROM('novedad')
        ->JOIN('INNER JOIN', 'empleado', 'empleado.id_empleado=novedad.empleado_id')
        ->JOIN('INNER JOIN', 'clasificacion_confiabilidad_rrhh', 'clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh=novedad.clas_conf_rrhh_id AND clasificacion_confiabilidad_rrhh.activate = 1 ')
        ->JOIN('INNER JOIN', 'clas_conf_rrhh_cargo', 'clas_conf_rrhh_cargo.id_clas_conf_rrhh=clasificacion_confiabilidad_rrhh.id_clas_conf_rrhh AND clas_conf_rrhh_cargo.activate = 1 AND clas_conf_rrhh_cargo.lider_servicio = 1 AND clas_conf_rrhh_cargo.id_cargo='.$Cargos->id_cargo)
        ->JOIN('INNER JOIN', 'empleado_cargo', 'empleado_cargo.id_empleado = empleado.id_empleado')
        ->JOIN('INNER JOIN', 'cargo', 'cargo.id_cargo = empleado_cargo.id_cargo AND cargo.activate=1')
        ->JOIN('LEFT JOIN', '(
			SELECT
			  a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, min(a.fecha_creacion) as f1, min(date_add(b.fecha_creacion, INTERVAL -1 DAY)) as f2
			from historial_bono_cargo as a
			inner join historial_bono_cargo AS b ON a.id_cargo = b.id_cargo and a.fecha_creacion < b.fecha_creacion
			group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono
			UNION
			select
			  a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, max(a.fecha_creacion) as fi, current_date AS f2
			from historial_bono_cargo as a
			where a.activate = 1
			group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono
		) AS bono', 'bono.id_cargo=cargo.id_cargo AND novedad.fecha_inicio BETWEEN cast(bono.f1 as date) and cast(bono.f2 as date)')
        ->groupBy('novedad.id_novedad')
        ->Where($cond);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id_novedad' => [
                        'asc' => ['id_novedad' => SORT_ASC,],
                        'desc' => ['id_novedad' => SORT_DESC,],
                    ],
                    'fecha_inicio' => [
                        'asc' => ['fecha_inicio' => SORT_ASC,],
                        'desc' => ['fecha_inicio' => SORT_DESC,],
                    ],
                    'fecha_fin' => [
                        'asc' => ['fecha_fin' => SORT_ASC,],
                        'desc' => ['fecha_fin' => SORT_DESC,],
                    ],
                    'empleado_id' => [
                        'asc' => ['empleado_id' => SORT_ASC,],
                        'desc' => ['empleado_id' => SORT_DESC,],
                    ],
                    'clas_conf_rrhh_id' => [
                        'asc' => ['clas_conf_rrhh_id' => SORT_ASC,],
                        'desc' => ['clas_conf_rrhh_id' => SORT_DESC,],
                    ],
                    'valor_desincentivo' => [
                        'asc' => ['valor_desincentivo' => SORT_ASC,],
                        'desc' => ['valor_desincentivo' => SORT_DESC,],
                    ],
                    'valor_descontado' => [
                        'asc' => ['valor_descontado' => SORT_ASC,],
                        'desc' => ['valor_descontado' => SORT_DESC,],
                    ],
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
            'id_novedad' => $this->id_novedad,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'empleado_id' => $this->empleado_id,
            'clas_conf_rrhh_id' => $this->clas_conf_rrhh_id,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'observaciones', $this->observaciones])
            ->andFilterWhere(['like', 'valor_desincentivo', $this->valor_desincentivo])
            ->andFilterWhere(['like', 'valor_descontado', $this->valor_descontado]);

        return $dataProvider;
    }
    public function bono_aplicable($fecha_inicio, $cargo, $id_empleado){


        $query = (new Query())
            ->select([
                'bono' => 'bono.valor_bono',
                'cargo' => 'cargo.nombre',
                'empleado' => 'empleado_cargo.id_empleado',
            ])
            ->from('cargo')
            ->JOIN('INNER JOIN', 'empleado_cargo', 'empleado_cargo.id_cargo = cargo.id_cargo AND empleado_cargo.id_empleado='.$id_empleado)
            ->JOIN('LEFT JOIN', '(SELECT
              a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, min(a.fecha_creacion) as f1, min(date_add(b.fecha_creacion, INTERVAL -1 DAY)) as f2
            from historial_bono_cargo as a
            inner join historial_bono_cargo AS b ON a.id_cargo = b.id_cargo and a.fecha_creacion < b.fecha_creacion
            group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono
            
            UNION
            
            select
              a.id_historial_bono_cargo, a.id_cargo, a.valor_bono, max(a.fecha_creacion) as fi, current_date AS f2
              -- min(a.fecha_creacion) as f1, min(date_add(b.fecha_creacion, INTERVAL -1 DAY)) as f2
            from historial_bono_cargo as a
            where a.activate = 1
            group by a.id_historial_bono_cargo, a.id_cargo, a.valor_bono) AS bono', 'bono.id_cargo=cargo.id_cargo AND "'.$fecha_inicio.'" BETWEEN cast(bono.f1 as date) and cast(bono.f2 as date)')
            ->where("cargo.id_cargo=:id_cargo", [":id_cargo" => $cargo]);

        $array_data = [];
        foreach($query->all() AS $key => $data){
            foreach($data AS $key1 => $data1){
                if($key1 == 'fuente'){
                    $fuente = $data1;
                }
                
                if($key1 == 'modo_deteccion' && (empty($data1) or !isset($data1))){
                    $data1 = $fuente;   
                }
    
                $array_data[$key][$key1] = $data1;
            }
        }
        return $array_data;
    }
}
