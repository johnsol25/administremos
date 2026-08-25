<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TareaTeorica;
use yii\db\Query;

/**
 * TareaTeoricaSearch represents the model behind the search form of `app\models\TareaTeorica`.
 */
class TareaTeoricaSearch extends TareaTeorica
{
	public $id_politica_mantenimiento;
	public $agrupador_tareas;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_teorica', 'ejecuciones', 'usuario_id', 'activate', 'id_accion', 'id_ejecucion', 'id_tipo_tarea', 'actividad', 'id_parte', 'id_clasificacion'], 'integer'],
            [['codigo', 'complemento', 'fecha_creacion', 'nodo_padre', 'id_politica_mantenimiento', 'agrupador_tareas'], 'safe'],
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

    public function search($params)
    {
		// echo "<pre>";print_r($params);
		$query = (new Query())
		->SELECT([
			'id_tarea_teorica' => 'tarea_teorica.id_tarea_teorica',		
			// 'nodo_padre' => 'padre.nombre',
			'nodo_padre' => 'estructura_arbol.taxonomia',
			'complemento' => "CONCAT(upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN upper(parte.nombre) ELSE upper(complemento.nombre) END))",
			'id_politica_mantenimiento' => 'parte.id_politica_mantenimiento',
			'id_clasificacion' => 'id_clasificacion',
			'agrupador_tareas' => 'agrupador_tareas.nombre',
			'activate' => "tarea_teorica.activate",
			'nro_cargos' => "count(tarea_teorica_cargo.id_tarea_teorica)",
		])
		->FROM('tarea_teorica')
		->JOIN('INNER JOIN', 'accion', 'tarea_teorica.id_accion = accion.id_accion')
		->JOIN('LEFT JOIN', 'parte', 'tarea_teorica.id_parte = parte.id_parte')
		->JOIN('LEFT JOIN', 'complemento', 'tarea_teorica.id_complemento = complemento.id_complemento')
		->JOIN('LEFT JOIN', 'estructura_arbol', 'estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol AND estructura_arbol.activate = 1')
		->JOIN('LEFT JOIN', 'estructura_arbol As padre', 'estructura_arbol.estructura_arbol_padre_id = padre.id_estructura_arbol AND padre.activate = 1')
		->JOIN('LEFT JOIN', 'tarea_teorica_cargo', 'tarea_teorica_cargo.id_tarea_teorica = tarea_teorica.id_tarea_teorica AND tarea_teorica_cargo.activate = 1')
		->JOIN('LEFT JOIN', 'agrupador_tareas', 'agrupador_tareas.id_agrupador_tareas = tarea_teorica.agrupacion_tarea AND agrupador_tareas.activate = 1');

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_tarea_teorica' => [
						'asc' => ['id_tarea_teorica' => SORT_ASC,],
						'desc' => ['id_tarea_teorica' => SORT_DESC,],
					],
					'nodo_padre' => [
						'asc' => ['nodo_padre' => SORT_ASC,],
						'desc' => ['nodo_padre' => SORT_DESC,],
					],
					'complemento' => [
						'asc' => ['complemento' => SORT_ASC,],
						'desc' => ['complemento' => SORT_DESC,],
					],
					'id_politica_mantenimiento' => [
						'asc' => ['id_politica_mantenimiento' => SORT_ASC,],
						'desc' => ['id_politica_mantenimiento' => SORT_DESC,],
					],
					'agrupador_tareas' => [
						'asc' => ['agrupador_tareas' => SORT_ASC,],
						'desc' => ['agrupador_tareas' => SORT_DESC,],
					],
					'activate' => [
						'asc' => ['tarea_teoricaactivate' => SORT_ASC,],
						'desc' => ['tarea_teorica.activate' => SORT_DESC,],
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
		$query->Where("CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN tarea_teorica.id_estructura_arbol IS NOT NULL ELSE 1=1 END");

        // grid filtering conditions
        $query->andFilterWhere([
            'tarea_teorica.id_tarea_teorica' => $this->id_tarea_teorica,
            'tarea_teorica.activate' => $this->activate,
            'parte.id_politica_mantenimiento' => $this->id_politica_mantenimiento,
        ]);

        $query->andFilterWhere(['like', 'estructura_arbol.taxonomia', trim($this->nodo_padre)]);
        $query->andFilterWhere(['like', "CONCAT(upper(accion.nombre),' ',(CASE WHEN upper(parte.nombre) IS NOT NULL THEN upper(parte.nombre) ELSE upper(complemento.nombre) END))", trim($this->complemento)]);
		$query->andFilterWhere(['like', 'agrupador_tareas.nombre', trim($this->agrupador_tareas)]);
		$query->groupBy('id_tarea_teorica,nodo_padre,complemento,id_politica_mantenimiento,id_clasificacion,activate,agrupador_tareas');

		return $dataProvider;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search_orig($params)
    {
		$cond = '1 = 1';
		if($params['TareaTeoricaSearch']['actividad']){
			$cond = "tarea_teorica.id_parte IN (
				SELECT id_parte FROM parte WHERE id_politica_mantenimiento = '".$params['TareaTeoricaSearch']['actividad']."' AND activate = 1
			)";
		}

        $query = TareaTeorica::find()
			->innerJoin('accion', 'accion.id_accion = tarea_teorica.id_accion AND accion.activate = 1')
            ->leftJoin('parte', 'parte.id_parte = tarea_teorica.id_parte AND parte.activate = 1')
            ->leftJoin('complemento', 'tarea_teorica.id_complemento = complemento.id_complemento AND complemento.activate = 1')
            ->where($cond);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_tarea_teorica' => $this->id_tarea_teorica,
            'ejecuciones' => $this->ejecuciones,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'tarea_teorica.activate' => $this->activate,
            'id_accion' => $this->id_accion,
            'id_ejecucion' => $this->id_ejecucion,
            'id_tipo_tarea' => $this->id_tipo_tarea,
            // 'actividad' => $this->actividad,
            'id_parte' => $this->id_parte,
            'id_clasificacion' => $this->id_clasificacion,
        ]);

        $query->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'estructura_arbol.taxonomia', trim($this->nodo_padre)])
            // ->andFilterWhere(['like', 'complemento', trim($this->complemento)]);
			->andFilterWhere(['like', "concat(TRIM(accion.nombre),' ',TRIM(parte.nombre))", trim($this->complemento)])
			->orFilterWhere(['like', "concat(TRIM(accion.nombre),' ',TRIM(complemento.nombre))", trim($this->complemento)]);

        return $dataProvider;
    }
}
