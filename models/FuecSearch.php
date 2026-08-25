<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Fuec;
use yii\db\Query;


/**
 * FuecSearch represents the model behind the search form of `app\models\Fuec`.
 */
class FuecSearch extends Fuec
{

    public $codigo_fuec;
    public $nro_contrato;
    public $fech_ini_vig;
    public $fech_veni_vig;
    public $responsable_fuec; 
    public $contratante;
    public $placa;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_fuec', 'id_empresa', 'id_contrato', 'id_activo', 'id_responsable', 'usuario_id', 'activate','nro_contrato'], 'integer'],
            [['responsable_fuec','contratante','placa','codigo_fuec'], 'string'],

            [['codigo', 'fecha_creacion'], 'safe'],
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
                if($key == 'id_contrato')
                    $key = 'contrato.'.$key;
                if($key == 'id_activo')
                    $key = 'activo.'.$key;
                if($key == 'id_contratante')
                    $key = 'contratante.'.$key;
                if($key == 'id_responsable' ||$key == 'id_fuec' )
                    $key = 'fuec.'.$key;

                if($value){
                    $cond.= $key ." = '".$value."' AND ";
                }
            }
        }

        $cond = TRIM($cond, ' AND ');
        // echo "<pre>";print_r($cond);die;


        $query = (new Query())
        ->SELECT([
            'activate' => 'fuec.activate',
            'id_fuec' => 'fuec.id_fuec',
            'codigo_fuec' => 'fuec.codigo',
            'id_contrato' => 'contrato.id_contrato',
            'nro_contrato' => 'contrato.nro_contrato',
            'fech_ini_vig' => 'contrato.fecha_inicio_vigencia',
            'fech_ven_vig' => 'contrato.fecha_fin_vigencia',
            'id_responsable' => 'empleado.id_empleado',
            'cc_responsable_fuec' => 'empleado.nro_identificacion',
            // 'responsable_fuec' => CONCATENATE('empleado.nombre',' ','empleado.apellido'),
            'responsable_fuec' => 'empleado.nombre',
            'id_contratante' => 'contratante.id_contratante',
            'contratante' => 'contratante.descripcion',
            'nit_contratante' => 'contratante.id_tributaria',
            'id_activo' => 'activo.id_activo',
            'placa' => 'activo.placa'
        ])

        ->FROM('fuec')
        ->JOIN('INNER JOIN', 'contrato', 'contrato.id_contrato=fuec.id_contrato AND contrato.activate = 1 ')
        ->JOIN('INNER JOIN', 'empleado', 'empleado.id_empleado=fuec.id_responsable AND empleado.activate = 1 ')
        ->JOIN('INNER JOIN', 'contratante', 'contratante.id_contratante=contrato.id_contratante AND contratante.activate = 1 ')
        ->JOIN('INNER JOIN', 'activo', 'activo.id_activo=fuec.id_activo AND activo.activate = 1 ')

        ->Where($cond) 
        ->groupBy('fuec.id_fuec');

    // echo "<pre>";print_r($query);die;


        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'codigo_fuec' => [
                        'asc' => ['codigo_fuec' => SORT_ASC,],
                        'desc' => ['codigo_fuec' => SORT_DESC,],
                    ],
                    'nro_contrato' => [
                        'asc' => ['nro_contrato' => SORT_ASC,],
                        'desc' => ['nro_contrato' => SORT_DESC,],
                    ],
                    'fech_ini_vig' => [
                        'asc' => ['fech_ini_vig' => SORT_ASC,],
                        'desc' => ['fech_ini_vig' => SORT_DESC,],
                    ],
                    'fech_ven_vig' => [
                        'asc' => ['fech_ven_vig' => SORT_ASC,],
                        'desc' => ['fech_ven_vig' => SORT_DESC,],
                    ],
                    'id_responsable' => [
                        'asc' => ['id_responsable' => SORT_ASC,],
                        'desc' => ['id_responsable' => SORT_DESC,],
                    ],
                    
                    'contratante' => [
                        'asc' => ['contratante' => SORT_ASC,],
                        'desc' => ['contratante' => SORT_DESC,],
                    ],

                    'placa' => [
                        'asc' => ['placa' => SORT_ASC,],
                        'desc' => ['placa' => SORT_DESC,],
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
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'fuec.activate' => $this->activate,
            'id_responsable' => $this->id_responsable            
        ]);

        $query->andFilterWhere(['like', 'contratante.descripcion', trim($this->contratante)]);
        $query->andFilterWhere(['like', 'placa', trim($this->placa)]);
        $query->andFilterWhere(['like', 'fuec.codigo', trim($this->codigo_fuec)]);
        $query->andFilterWhere(['like', 'contrato.nro_contrato', trim($this->nro_contrato)]);
        // $query->andFilterWhere(['like', 'empleado.nombre', trim($this->responsable_fuec)]);

        return $dataProvider;
    }
}
