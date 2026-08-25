<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\MantoExterno;
use yii\db\Query;

/**
 * MantoExternoSearch represents the model behind the search form of `app\models\MantoExterno`.
 */
class MantoExternoSearch extends MantoExterno
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_manto_externo', 'id_solicitud_trabajo', 'kilometraje', 'usuario_id', 'id_activo'], 'integer'],
            [['fecha', 'observaciones', 'fecha_creacion', 'codigo', 'placa'], 'safe'],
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
        $query = MantoExterno::find()
            ->innerJoin('activo', 'activo.id_activo = manto_externo.id_activo')
            ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv]);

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
            'id_manto_externo' => $this->id_manto_externo,
            'fecha' => $this->fecha,
            'id_solicitud_trabajo' => $this->id_solicitud_trabajo,
            'kilometraje' => $this->kilometraje,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'id_activo' => $this->id_activo,
        ]);

        $query->andFilterWhere(['like', 'observaciones', $this->observaciones])
            ->andFilterWhere(['like', 'activo.codigo', $this->codigo])
            ->andFilterWhere(['like', 'activo.placa', $this->placa]);

        return $dataProvider;
    }

    public function registroMantoExterno(){
        $query = (new Query())
            ->select([
                'id_manto_externo' => 'man_ext.id_manto_externo',
                'fecha_registro' => 'man_ext.fecha_creacion',
                'codigo' => 'man_ext.codigo',
                'placa' => 'man_ext.placa',                
                'kilometraje' => 'man_ext.kilometraje',                
                'observaciones' => 'man_ext.observaciones',
                'documento' => 'doc.nombre',
                'id_solicitud_trabajo' => 'man_ext.id_solicitud_trabajo',
                'costo' => 'man_ext.costo'
            ])
            ->from('manto_externo AS man_ext')
            ->join('INNER JOIN', 'activo AS act', 'man_ext.id_activo = act.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv)
            ->join('LEFT JOIN', 'documento AS doc', 'man_ext.id_manto_externo = doc.id_manto_externo AND doc.tipo = 8 AND doc.activate = 1')
            ->andFilterWhere(['=', 'man_ext.activate', 1]);
        $data = $query->all();
        $array_data = [];$array_data_documento = [];
        foreach ($data as $key => $value) {
            $array_data[$value['id_manto_externo']] = [
                'fecha_registro' => $value['fecha_registro'],
                'codigo' => $value['codigo'],
                'placa' => $value['placa'],
                'kilometraje' => $value['kilometraje'],
                'observaciones' => $value['observaciones'],
                'id_solicitud_trabajo' => $value['id_solicitud_trabajo'],
                'costo' => number_format($value['costo']),
            ];

            $array_data_documento[$value['id_manto_externo']][$value['documento']] = [];
            if($value['documento']){
                $array_data_documento[$value['id_manto_externo']][$value['documento']] = [
                    'documento' => $value['documento'],
                ];
            }            
        }

        foreach ($array_data as $key => $value) {//print_r($array_data_tercero);
            if(isset($array_data_documento[$key]))
                array_push($array_data[$key], $array_data_documento[$key]);
        }
        return $array_data;
    }

}
