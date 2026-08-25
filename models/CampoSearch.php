<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Campo;
use yii\db\Query;

/**
 * CampoSearch represents the model behind the search form of `app\models\Campo`.
 */
class CampoSearch extends Campo
{
    public $tipo_instrumento;
    public $id_tarea_teorica;
    public $id_cargo;
    public $id_tematica;
    public $tipo_campo; 
    public $pregunta;
    public $imagen;
    public $id_opcion;
    public $opcion_correcta;

    public $activate;
    public $tematica_nombre;
    public $id_campo;
    public $codigo_campo;
    

    /**
     * {@inheritdoc}
     */
    
    public function rules()
    {
        return [
            [['id_tematica', 'id_campo'], 'integer'],
            [['activate', 'tipo_instrumento','tipo_campo','pregunta','tematica_nombre','imagen','codigo_campo'], 'string'],
           // [['tipo_instrumento','id_tarea_teorica','id_cargo','id_tematica','tipo_campo','pregunta','id_opcion','opcion_correcta'], 'required'],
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
        //$cond = "plan_trabajo.activate = 1 AND activo.id_activo like '%".$params['CampoSearch']['id_activo']."%'";    

        $cond = 'campo.id_campo > 0';
        if(!empty($params['params_busqueda'])){
            foreach ($params['params_busqueda'] as $key => $value) {
                if($key == 'id_tarea_teorica')
                    $key = ' AND campo_tarea_teorica.'.$key;
                if($key == 'id_cargo')
                    $key = ' AND campo_cargo.'.$key;
                if($key == 'id_tematica')
                    $key = ' AND campo.'.$key;
                if($key == 'tipo_campo')
                    $key = ' AND campo.'.$key;
                if($key == 'tipo_instrumento')
                    $key = ' AND campo.'.$key;

                if($value){
                    $cond.= $key ." = '".$value."'  ";
                }
            }
        }

        $cond = TRIM($cond, ' AND ');
		if($params['is_tipo_instrumento'] == 1){
			$cond.= $cond?' AND campo.tipo_instrumento <> 0':'campo.tipo_instrumento <> 0';
			$query = (new Query())
			->SELECT([
				'id_campo' => 'campo.id_campo',
				'codigo_campo' => 'campo.codigo',
				'tipo_campo' => 'campo.tipo_campo',
				'activate' => 'campo.activate',
				'imagen' => 'campo.imagen',
				'tipo_instrumento' => 'campo.tipo_instrumento',
				'opcion_correcta' => 'campo_opcion.opcion_correcta',
				'id_opcion' => 'opcion.id_opcion',
				'opcion' => 'opcion.nombre',
				'id_tarea_teorica' => 'tarea_teorica.id_tarea_teorica',
				'pregunta'=>'campo.label',
				'complemento' => 'tarea_teorica.complemento',
				'id_cargo' => 'cargo.id_cargo',
				'cargo_nombre' => 'cargo.nombre',
				'id_tematica' => 'tematica.id_tematica',
				'tematica_nombre' => 'tematica.nombre'
			])
			->FROM('campo')
			->JOIN('INNER JOIN', 'tematica', 'tematica.id_tematica=campo.id_tematica AND tematica.activate = 1 ')
			->JOIN('LEFT JOIN', 'campo_tarea_teorica', 'campo_tarea_teorica.id_campo=campo.id_campo AND campo_tarea_teorica.activate = 1 ')
			->JOIN('LEFT JOIN', 'tarea_teorica', 'tarea_teorica.id_tarea_teorica=campo_tarea_teorica.id_tarea_teorica AND tarea_teorica.activate = 1')
			->JOIN('INNER JOIN', 'campo_cargo', 'campo_cargo.id_campo=campo.id_campo AND campo_cargo.activate = 1')
			->JOIN('INNER JOIN', 'cargo', 'cargo.id_cargo=campo_cargo.id_cargo AND cargo.activate = 1')
			->JOIN("LEFT JOIN", 'campo_opcion', 'campo_opcion.id_campo=campo.id_campo')
			->JOIN("LEFT JOIN", 'opcion', 'opcion.id_opcion=campo_opcion.id_opcion AND opcion.activate = 1')
			->Where($cond) 
			->groupBy('campo.id_campo');

			// add conditions that should always apply here
			$dataProvider = new ActiveDataProvider([
				'query' => $query,
				'sort' => [
					'attributes' => [
						'id_campo' => [
							'asc' => ['id_campo' => SORT_ASC,],
							'desc' => ['id_campo' => SORT_DESC,],
						],
						'codigo_campo' => [
							'asc' => ['codigo_campo' => SORT_ASC,],
							'desc' => ['codigo_campo' => SORT_DESC,],
						],
						'tipo_campo' => [
							'asc' => ['tipo_campo' => SORT_ASC,],
							'desc' => ['tipo_campo' => SORT_DESC,],
						],
						'imagen' => [
							'asc' => ['imagen' => SORT_ASC,],
							'desc' => ['imagen' => SORT_DESC,],
						],
						'tipo_instrumento' => [
							'asc' => ['tipo_instrumento' => SORT_ASC,],
							'desc' => ['tipo_instrumento' => SORT_DESC,],
						],
						'complemento' => [
							'asc' => ['complemento' => SORT_ASC,],
							'desc' => ['complemento' => SORT_DESC,],
						],
						'activate' => [
							'asc' => ['activate' => SORT_ASC,],
							'desc' => ['activate' => SORT_DESC,],
						],
						'pregunta' => [
							'asc' => ['pregunta' => SORT_ASC,],
							'desc' => ['pregunta' => SORT_DESC,],
						],
						'tematica_nombre' => [
							'asc' => ['tematica_nombre' => SORT_ASC,],
							'desc' => ['tematica_nombre' => SORT_DESC,],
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
				'campo.tipo_campo' => $this->tipo_campo,
				'campo.id_campo' => $this->id_campo,
				'campo.activate' => $this->activate,
				'tipo_instrumento' => $this->tipo_instrumento,
			]);

			$query->andFilterWhere(['like', 'label', trim($this->pregunta)]);
			$query->andFilterWhere(['like', 'tematica.nombre', trim($this->tematica_nombre)]);
				
			
		}else{
			$cond.= $cond?' AND campo.tipo_instrumento = 0':'campo.tipo_instrumento = 0';

			$query = (new Query())
			->SELECT([
				'id_campo' => 'campo.id_campo',
				'codigo_campo' => 'campo.codigo',
				'tipo_campo' => 'campo.tipo_campo',
				'activate' => 'campo.activate',
				'imagen' => 'campo.imagen',
				'tipo_instrumento' => 'campo.tipo_instrumento',
				'pregunta'=>'campo.label',
				'complemento' => 'campo.nombre_tabladb',
				'tematica_nombre' => 'campo.nombre'
			])
			->FROM('campo')
			->Where($cond) 
			->groupBy('campo.id_campo');

			// add conditions that should always apply here
			$dataProvider = new ActiveDataProvider([
				'query' => $query,
				'sort' => [
					'attributes' => [
						'codigo_campo' => [
							'asc' => ['codigo_campo' => SORT_ASC,],
							'desc' => ['codigo_campo' => SORT_DESC,],
						],
						'tematica_nombre' => [
							'asc' => ['tematica_nombre' => SORT_ASC,],
							'desc' => ['tematica_nombre' => SORT_DESC,],
						],
						'pregunta' => [
							'asc' => ['pregunta' => SORT_ASC,],
							'desc' => ['pregunta' => SORT_DESC,],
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

			$query->andFilterWhere([
				'campo.codigo' => $this->codigo_campo,
				'campo.activate' => $this->activate,
			]);

			$query->andFilterWhere(['like', 'nombre', trim($this->tematica_nombre)]);
			$query->andFilterWhere(['like', 'label', trim($this->pregunta)]);
		}

        return $dataProvider;
    }
}
