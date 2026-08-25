<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\RegistroConsulta;
use yii\db\Query;

/**
 * RegistroConsultaSearch represents the model behind the search form of `app\models\RegistroConsulta`.
 */
class RegistroConsultaSearch extends RegistroConsulta
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_registro_consulta', 'nro_consulta', 'usuario_id'], 'integer'],
            [['id_empleado'], 'string'],
            [['fuente', 'fecha_creacion'], 'safe'],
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
        $query = RegistroConsulta::find()
            ->innerJoin('empleado', 'empleado.id_empleado = registro_consulta.id_empleado AND empleado.activate = 1')
            ->andWhere(['empleado.id_empresa' => Yii::$app->user->identity->id_empresa]);

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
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
            'id_registro_consulta' => $this->id_registro_consulta,
            'nro_consulta' => $this->nro_consulta,
            // 'id_empleado' => $this->id_empleado,
            'usuario_id' => $this->usuario_id,
            'cast(registro_consulta.fecha_creacion as date)' => $this->fecha_creacion,
        ]);

        $query->andFilterWhere(['like', 'fuente', $this->fuente]);
        $query->andFilterWhere(['like', 'lower(nombre)', strtolower($this->id_empleado)]);

        return $dataProvider;
    }

    function datosReporte($id_reporte){
        $query = (new Query())
            ->select([
                'id_registro_consulta' => 'reg_con.id_registro_consulta',
                'nro_registro_consulta' => 'reg_con.nro_consulta',
                'fecha_registro' => 'reg_con.fecha_creacion',
                'empleado' => "CONCAT(emp.nombre,' ',emp.apellido)",
                'documento' => 'doc.nombre',
            ])
            ->from('registro_consulta AS reg_con')
            ->join('INNER JOIN', 'empleado AS emp', 'reg_con.id_empleado = emp.id_empleado')
            ->join('INNER JOIN', 'documento AS doc', 'doc.id_registro_consulta = reg_con.id_registro_consulta AND doc.activate = 1')
            ->andFilterWhere(['=', 'reg_con.id_registro_consulta', $id_reporte])
            ->andFilterWhere(['=', 'reg_con.activate', 1]);
        $data = $query->all();
        // echo "<pre>";print_r($data);die;
        $array_data = [];$array_data_tercero = [];$array_data_testigo = [];$array_data_documento = [];
        foreach ($data as $key => $value) {
            $array_data[$value['id_registro_consulta']] = [
                'nro_registro_consulta' => $value['nro_registro_consulta'],
                'fecha_registro' => $value['fecha_registro'],
                'empleado' => $value['empleado'],
            ];

            $array_data_documento[$value['id_registro_consulta']][$value['documento']] = [];
            if($value['documento']){
                $array_data_documento[$value['id_registro_consulta']][$value['documento']] = [
                    'documento' => $value['documento'],
                ];
            }
        } 

        foreach ($array_data as $key => $value) {//print_r($array_data_tercero);
            if(isset($array_data_documento[$key]))
                array_push($array_data[$key], $array_data_documento[$key]);
        }
        // ECHO "<PRE>";print_r($array_data);die;
        return $array_data;
    }






}
