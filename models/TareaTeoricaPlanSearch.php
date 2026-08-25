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
class TareaTeoricaPlanSearch extends TareaTeorica
{
	// public $id_tarea_teorica;
	public $padre;
	public $tarea;
	public $politica_mantenimiento;

	
	
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_teorica', 'ejecuciones', 'usuario_id', 'activate', 'politica_mantenimiento', 'id_accion', 'id_ejecucion', 'id_tipo_tarea', 'id_parte', 'id_clasificacion'], 'integer'],
            [['tarea','padre'], 'string'],
            [['codigo', 'complemento', 'fecha_creacion','padre'], 'safe'],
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

    public function search($params){
		// echo "<pre>";print_r($params);

		$cond = 'tarea_teorica.activate=1';
		if($params['TareaTeoricaPlanSearch']['politica_mantenimiento']){
			$cond.= " AND tarea_politica.id_politica = ".$params['TareaTeoricaPlanSearch']['politica_mantenimiento'];
		}

		$query = (new Query())
		->SELECT([
			'id_tarea_teorica' => 'tarea_teorica.id_tarea_teorica',
			'id_tarea_politica' => 'tarea_politica.id_tarea_politica',
			'padre' => 'est_arb_padre.taxonomia',
			// 'parte_padre' => 'est_arb_padre.nombre',
			// 'nodo_padre' => 'tarea_teorica.nodo_padre',
			// 'tarea_padre' => "CONCAT(trim(accion_tarea_padre.nombre),' ',trim(parte_tarea_padre.nombre))",
			// 'tarea_padre' => 'tar_teo_pad.complemento',
			'tarea' => "CONCAT(trim(accion.nombre),' ',CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN trim(parte.nombre) ELSE trim(complemento.nombre) END)",			
			'politica_mantenimiento' => 'politica.id_politica',
			// 'actividad' => 'politica.nombre',
		])
		->FROM('tarea_teorica')
		->JOIN('INNER JOIN', 'accion', 'accion.id_accion = tarea_teorica.id_accion AND accion.activate = 1')
		->JOIN('LEFT JOIN', 'parte', 'parte.id_parte = tarea_teorica.id_parte AND parte.activate = 1')
		->JOIN('LEFT JOIN', 'complemento', 'complemento.id_complemento = tarea_teorica.id_complemento AND complemento.activate = 1')
		->JOIN('LEFT JOIN', 'tarea_politica', 'tarea_teorica.id_tarea_teorica = tarea_politica.id_tarea_teorica AND tarea_politica.activate = 1')
		->JOIN('LEFT JOIN', 'politica', 'politica.id_politica = tarea_politica.id_politica AND politica.activate = 1')
		// CONSULTA PARTE PADRE
		->JOIN('LEFT JOIN', 'estructura_arbol', 'estructura_arbol.id_estructura_arbol = tarea_teorica.id_estructura_arbol AND estructura_arbol.activate = 1')
		->JOIN('LEFT JOIN', 'estructura_arbol AS est_arb_padre', 'est_arb_padre.id_estructura_arbol = estructura_arbol.estructura_arbol_padre_id AND est_arb_padre.activate = 1')
		// CONSULTA TAREA PADRE
		->JOIN('LEFT JOIN', 'tarea_politica AS tar_pol_pad', 'tar_pol_pad.id_tarea_politica = tarea_politica.tarea_politica_padre_id AND tar_pol_pad.activate = 1')
		->JOIN('LEFT JOIN', 'tarea_teorica AS tar_teo_pad', 'tar_teo_pad.id_tarea_teorica = tar_pol_pad.id_tarea_teorica AND tar_teo_pad.activate = 1')
		->JOIN('LEFT JOIN', 'accion AS accion_tarea_padre', 'accion_tarea_padre.id_accion = tar_teo_pad.id_accion AND accion_tarea_padre.activate = 1')
		->JOIN('LEFT JOIN', 'parte AS parte_tarea_padre', 'parte_tarea_padre.id_parte = tar_teo_pad.id_parte AND parte_tarea_padre.activate = 1')
		->Where($cond)
		->andWhere(['IN', 'tarea_politica.id_politica' , array(Yii::$app->params['politicas_manto']['MPFF'], Yii::$app->params['politicas_manto']['MPFV'])])
		->andWhere(['tarea_teorica.id_clasificacion' => Yii::$app->params['id_area_gestion_activos']]);
		
        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_tarea_teorica' => [
						'asc' => ['id_tarea_teorica' => SORT_ASC,],
						'desc' => ['id_tarea_teorica' => SORT_DESC,],
					],
					'padre' => [
						'asc' => ['padre' => SORT_ASC,],
						'desc' => ['padre' => SORT_DESC,],
					],
					'tarea' => [
						'asc' => ['tarea' => SORT_ASC,],
						'desc' => ['tarea' => SORT_DESC,],
					],
					'politica_mantenimiento' => [
						'asc' => ['politica_mantenimiento' => SORT_ASC,],
						'desc' => ['politica_mantenimiento' => SORT_DESC,],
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
            'tarea_teorica.id_tarea_teorica' => $this->id_tarea_teorica,
            'politica.id_politica' => $this->politica_mantenimiento,
        ]);	
		
        $query->andFilterWhere(['like', 'est_arb_padre.nombre', $this->padre])
            ->andFilterWhere(['like', "CONCAT(trim(accion.nombre),' ',(CASE WHEN tarea_teorica.id_parte IS NOT NULL THEN trim(parte.nombre) ELSE complemento.nombre END)
			)", $this->tarea]);

		return $dataProvider;
    }
}
