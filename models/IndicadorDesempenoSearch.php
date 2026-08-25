<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\IndicadorDesempeno;
use yii\db\Query;

/**
 * IndicadorDesempenoSearch represents the model behind the search form of `app\models\IndicadorDesempeno`.
 */
class IndicadorDesempenoSearch extends IndicadorDesempeno
{
    public $id_empleado;
    public $id_variable_control;
    public $fecha_programacion;
    public $fecha_fin_programacion;
    public $fecha_ejecucion;
    public $fecha_fin_ejecucion;
    public $valor_var_ejecucion;
    public $valor_var_programacion;
    public $activate;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_indicador_desempeno', 'id_empleado', 'id_variable_control', 'activate'], 'integer'],
            [['valor_var_programacion'], 'number'],
            [['valor_var_ejecucion'], 'number'],
            [['fecha_fin_ejecucion','fecha_programacion','fecha_fin_programacion','fecha_ejecucion','fecha_creacion'], 'safe'],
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
        $subquery=(new Query())
            ->SELECT([
                'id_indicador_desempeno' => 'id_indicador_desempeno',
                'id_empleado' => 'id_empleado',
                'id_variable_control' => 'id_variable_control',
                'valor_var_programacion' => 'SUM(valor_var_programacion)',
                'valor_var_ejecucion' => 'SUM(valor_var_ejecucion)',
                'fecha_programacion' => 'fecha_programacion',
                'fecha_fin_ejecucion' => 'fecha_fin_ejecucion',
                'fecha_fin_programacion' => 'fecha_fin_programacion',
                'fecha_ejecucion' => 'fecha_ejecucion',
                'usuario_id' => 'usuario_id',
                'activate' => 'activate',
                'fecha_creacion' => 'fecha_creacion'

            ])

            ->FROM('indicador_desempeno')
            ->groupBy('indicador_desempeno.fecha_fin_programacion,indicador_desempeno.id_empleado,indicador_desempeno.id_variable_control');

        $query = (new Query())
        ->SELECT ('*')

        ->FROM(['u' => $subquery]);
        
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id_empleado' => [
                        'asc' => ['id_empleado' => SORT_ASC,],
                        'desc' => ['id_empleado' => SORT_DESC,],
                    ],
                    'id_variable_control' => [
                        'asc' => ['id_variable_control' => SORT_ASC,],
                        'desc' => ['id_variable_control' => SORT_DESC,],
                    ],
                    'fecha_programacion' => [
                        'asc' => ['fecha_programacion' => SORT_ASC,],
                        'desc' => ['fecha_programacion' => SORT_DESC,],
                    ],
                    'fecha_fin_programacion' => [
                        'asc' => ['fecha_fin_programacion' => SORT_ASC,],
                        'desc' => ['fecha_fin_programacion' => SORT_DESC,],
                    ],
                    'fecha_ejecucion' => [
                        'asc' => ['fecha_ejecucion' => SORT_ASC,],
                        'desc' => ['fecha_ejecucion' => SORT_DESC,],
                    ],
                    'fecha_fin_ejecucion' => [
                        'asc' => ['fecha_fin_ejecucion' => SORT_ASC,],
                        'desc' => ['fecha_fin_ejecucion' => SORT_DESC,],
                    ],
                    'valor_var_programacion' => [
                        'asc' => ['valor_var_programacion' => SORT_ASC,],
                        'desc' => ['valor_var_programacion' => SORT_DESC,],
                    ],
                    
                    'valor_var_ejecucion' => [
                        'asc' => ['valor_var_ejecucion' => SORT_ASC,],
                        'desc' => ['valor_var_ejecucion' => SORT_DESC,],
                    ],

                    'activate' => [
                        'asc' => ['activate' => SORT_ASC,],
                        'desc' => ['activate' => SORT_DESC,],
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
            'id_indicador_desempeno' => $this->id_indicador_desempeno,
            'id_variable_control' => $this->id_variable_control,
            'id_empleado' => $this->id_empleado,
            'fecha_programacion' => $this->fecha_programacion,
            'fecha_fin_programacion' => $this->fecha_fin_programacion,
            'fecha_fin_ejecucion' => $this->fecha_fin_ejecucion,
            'fecha_ejecucion' => $this->fecha_ejecucion,
            'usuario_id' => $this->usuario_id,
            'activate' => $this->activate,
            'fecha_creacion' => $this->fecha_creacion,
        ]);

        $query->andFilterWhere(['like', 'activate', trim($this->activate)])
            ->andFilterWhere(['like', 'valor_var_programacion', $this->valor_var_programacion])
            ->andFilterWhere(['like', 'valor_var_ejecucion', $this->valor_var_ejecucion]);


        return $dataProvider;
    }

    public function registro_archivos(){
        $query = (new Query())
            ->select([
                'fecha_creacion' => 'fecha_creacion',
                'minimo' => 'MIN(CAST(fecha_programacion AS date))',
                'maximo' => 'MAX(CAST(fecha_programacion AS date))',
            ])
            ->from('indicador_desempeno')
            ->groupBy('CAST(fecha_creacion AS date)')
            ->orderBy('CAST(fecha_creacion AS date)')
            ->limit('10');

        $array_archivos = [];//echo "<pre>";print_r($query->all());
        foreach ($query->all() as $key => $value) {
            $array_archivos[$value['fecha_creacion']]['fecha_inicial'] = $value['minimo'];
            $array_archivos[$value['fecha_creacion']]['fecha_final'] = $value['maximo'];
        }
        return $array_archivos;
    }

    /*
    ** Este metodo pra consultar el detalle de los registros 
    */
    public function detalle_registro($id_indicador_desempeno){
        if($id_indicador_desempeno==0){            
            $query = "
                SELECT
                  `id_indicador_desempeno` AS `id_indicador_desempeno`, 
                  `id_empleado` AS `id_empleado`, 
                  `id_variable_control` AS `id_variable_control`, 
                  SUM(valor_var_programacion) AS `valor_var_programacion`, 
                  SUM(valor_var_ejecucion) AS `valor_var_ejecucion`, 
                  `fecha_programacion` AS `fecha_programacion`, 
                  `fecha_fin_programacion` AS `fecha_fin_programacion`, 
                  `fecha_ejecucion` AS `fecha_ejecucion`, 
                  `fecha_fin_ejecucion` AS `fecha_fin_ejecucion`, 
                  `usuario_id` AS `usuario_id`, 
                  `activate` AS `activate`, 
                  `fecha_creacion` AS `fecha_creacion` 
                FROM `indicador_desempeno` 
                GROUP BY `indicador_desempeno`.`fecha_fin_programacion`, `indicador_desempeno`.`id_empleado`, `indicador_desempeno`.`id_variable_control`";

            $result = Yii::$app->db->createCommand($query)->queryAll();
            return $result;

        }

        $parametros="
            SELECT 
               `id_empleado` AS `id_empleado`, 
               `id_variable_control` AS `id_variable_control`,
               `fecha_programacion` AS `fecha_fin_programacion`
            FROM `indicador_desempeno` 
            WHERE id_indicador_desempeno= ".$id_indicador_desempeno;

        $result = Yii::$app->db->createCommand($parametros)->queryAll();
        $array_parametros = [];
        foreach ($result as $value) {
            $array_parametros['id_empleado'] = $value['id_empleado'];
            $array_parametros['id_variable_control'] = $value['id_variable_control'];
            $array_parametros['fecha_fin_programacion'] = $value['fecha_fin_programacion'];
        }

        $query = "
            SELECT *
            FROM(
                SELECT
                  `id_indicador_desempeno` AS `id_indicador_desempeno`, 
                  `id_empleado` AS `id_empleado`, 
                  `id_variable_control` AS `id_variable_control`, 
                  SUM(valor_var_programacion) AS `valor_var_programacion`, 
                  SUM(valor_var_ejecucion) AS `valor_var_ejecucion`, 
                  `fecha_programacion` AS `fecha_programacion`, 
                  `fecha_fin_programacion` AS `fecha_fin_programacion`, 
                  `fecha_ejecucion` AS `fecha_ejecucion`, 
                  `fecha_fin_ejecucion` AS `fecha_fin_ejecucion`, 
                  `usuario_id` AS `usuario_id`, 
                  `activate` AS `activate`, 
                  `fecha_creacion` AS `fecha_creacion` 
                FROM `indicador_desempeno` 
                GROUP BY `indicador_desempeno`.`fecha_fin_programacion`, `indicador_desempeno`.`id_empleado`, `indicador_desempeno`.`id_variable_control`
            ) AS programacion WHERE id_empleado=".$array_parametros['id_empleado']." AND id_variable_control=".$array_parametros['id_variable_control']." AND fecha_programacion ='".$array_parametros['fecha_fin_programacion']."'"; 

        $result = Yii::$app->db->createCommand($query)->queryAll();
        $array_datos = [];
        foreach ($result as $value) {
            $array_datos['id_indicador_desempeno'] = $value['id_indicador_desempeno'];
            $array_datos['id_empleado'] = $value['id_empleado'];
            $array_datos['id_variable_control'] = $value['id_variable_control'];
            $array_datos['valor_var_programacion'] = $value['valor_var_programacion'];
            $array_datos['valor_var_ejecucion'] = $value['valor_var_ejecucion'];
            $array_datos['fecha_programacion'] = $value['fecha_programacion'];
            $array_datos['fecha_fin_programacion'] = $value['fecha_fin_programacion'];
            $array_datos['fecha_ejecucion'] = $value['fecha_ejecucion'];
            $array_datos['fecha_fin_ejecucion'] = $value['fecha_fin_ejecucion'];
            $array_datos['usuario_id'] = $value['usuario_id'];
            $array_datos['activate'] = $value['activate'];
            $array_datos['fecha_creacion'] = $value['fecha_creacion'];
        }
        return $array_datos;      
    }

}
