<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PncTarea;

/**
 * PncTareaSearch represents the model behind the search form of `app\models\PncTarea`.
 */
class PncTareaSearch extends PncTarea
{
	public $estado_evento;
	public $pestañas_diligenciadas;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pnc_tarea', 'id_tarea', 'id_parte_marca', 'id_orden_trabajo', 'id_tarea_montaje', 'id_orden_trabajo_montaje', 'id_empleado', 'id_proveedor', 'id_momento_deteccion', 'id_sintoma', 'id_causa_basica', 'id_causa_inmediata', 'id_empresa', 'activate', 'usuario_id'], 'integer'],
			[['estado_evento','pestañas_diligenciadas','fecha_pnc','id_empleado', 'id_parte'], 'string'],
            [['estado_evento','pestañas_diligenciadas','observacion_no_conformidad', 'proceso', 'fecha_creacion'], 'safe'],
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
		// echo "<pre>post = ";print_r($params);// die;
		$cond = '1=1';
		if($params['PncTareaSearch']['estado_evento']){
			$cond.= ' AND cierre_pnc.id_estado_evento = '.$params['PncTareaSearch']['estado_evento'];
		}

		foreach($params['condicion_bavanzada'] AS $key => $value){
			if($value){
				if($key != 'fecha_inicio' && $key != 'fecha_final'){
					$cond.= " AND pnc_tarea.$key = '".TRIM($value)."'";
				}
			}
		}

		if($params['condicion_bavanzada']['fecha_inicio'] && !$params['condicion_bavanzada']['fecha_final']){
			$cond.= " AND CAST(pnc_tarea.fecha_pnc AS date) >= '".$params['condicion_bavanzada']['fecha_inicio']."'";
		}

		if($params['condicion_bavanzada']['fecha_final'] && !$params['condicion_bavanzada']['fecha_inicio']){
			$cond.= " AND CAST(pnc_tarea.fecha_pnc AS date) <= '".$params['condicion_bavanzada']['fecha_final']."'";
		}

		if($params['condicion_bavanzada']['fecha_inicio'] && $params['condicion_bavanzada']['fecha_final']){
			$cond.= " AND (CAST(pnc_tarea.fecha_pnc AS date) between '".$params['condicion_bavanzada']['fecha_inicio']."' AND '".$params['condicion_bavanzada']['fecha_final']."')";
		}

// die('cond = '.$cond);

        $query = PncTarea::find()
			->leftJoin('cierre_pnc','cierre_pnc.id_pnc_tarea = pnc_tarea.id_pnc_tarea')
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
            'pnc_tarea.id_pnc_tarea' => $this->id_pnc_tarea,
            // 'fecha_pnc' => $this->fecha_pnc,
            'id_tarea' => $this->id_tarea,
            // 'id_parte' => $this->id_parte,
            'id_parte_marca' => $this->id_parte_marca,
            'id_orden_trabajo' => $this->id_orden_trabajo,
            'id_tarea_montaje' => $this->id_tarea_montaje,
            'id_orden_trabajo_montaje' => $this->id_orden_trabajo_montaje,
            // 'id_empleado' => $this->id_empleado,
            'id_proveedor' => $this->id_proveedor,
            'id_momento_deteccion' => $this->id_momento_deteccion,
            'id_sintoma' => $this->id_sintoma,
            'id_causa_basica' => $this->id_causa_basica,
            'id_causa_inmediata' => $this->id_causa_inmediata,
            'id_empresa' => $this->id_empresa,
			'pnc_tarea.activate' => 1,
            // 'pnc_tarea.fecha_creacion' => $this->fecha_creacion,
            'usuario_id' => $this->usuario_id,
        ]);

		$cond_fechas = '1=1';
		if(!empty($params['PncTareaSearch'])){
			if($params['PncTareaSearch']['fecha_inicio'] && !$params['PncTareaSearch']['fecha_final']){
				// $cond_fechas.= " AND CAST(pnc_tarea.fecha_creacion AS date) = '".$value."'";
				$query->andFilterWhere(['>=', 'CAST(pnc_tarea.fecha_creacion AS date)', $value]);
			}

			if($params['PncTareaSearch']['fecha_final'] && !$params['PncTareaSearch']['fecha_inicio']){
				// $cond_fechas.= " AND CAST(pnc_tarea.fecha_creacion AS date) = '".$value."'";
				$query->andFilterWhere(['<=', 'CAST(pnc_tarea.fecha_creacion AS date)', $value]);
			}

			if($params['PncTareaSearch']['fecha_inicio'] && $params['PncTareaSearch']['fecha_final']){
				// $cond_fechas.= " AND pnc_tarea.fecha_creacion BETWEEN '".$params['PncTareaSearch']['fecha_inicio']."' AND '".$params['PncTareaSearch']['fecha_final']."'";
				$query->andFilterWhere(['between', 'CAST(pnc_tarea.fecha_creacion AS date)', $params['PncTareaSearch']['fecha_inicio'], $params['PncTareaSearch']['fecha_final']]);
			}

			if($params['PncTareaSearch']['id_empleado']){
				$empl = Empleado::find()
					->select('id_empleado')
					->where("concat(trim(nombre),' ',trim(apellido)) like :nombre",[':nombre'=>'%'.$this->id_empleado.'%'])
				->all();
				// echo "<pre>empl ";print_r($empl);
				$array_emp = [];
				foreach($empl AS $dempl){
					$array_emp[] = $dempl->id_empleado;
				}

				$count = count($array_emp ?? []);
				if($count == 0){
					$query->andFilterWhere(['=', 'id_empleado', '-1']);
				}else{
					$query->andFilterWhere(['IN', 'id_empleado', $array_emp]);
				}
			}
		}

		if($this->id_parte){
			$refInt = Parte::find()
				->select('id_parte')
				->where("referencia_inteligente like '%".$this->id_parte."%'")
			->all();
			$array = [];
			foreach($refInt AS $values){
				$array[] = $values->id_parte;
			}

			$query->andFilterWhere(['IN', 'id_parte', $array]);
		}

		if($this->pestañas_diligenciadas == 2){
			$query->innerJoin('`envio_garantia_pnc` ON `envio_garantia_pnc`.`id_pnc_tarea` = `pnc_tarea`.`id_pnc_tarea`');
		}

		if($this->pestañas_diligenciadas == 3){
			$query->innerJoin('`proveedor_pnc` ON `proveedor_pnc`.`id_pnc_tarea` = `pnc_tarea`.`id_pnc_tarea`');
		}
		
		if($this->pestañas_diligenciadas == 4){
			$query->innerJoin('`cierre_pnc` AS cierre ON `cierre`.`id_pnc_tarea` = `pnc_tarea`.`id_pnc_tarea`');
		}

        $query->andFilterWhere(['like', 'observacion_no_conformidad', $this->observacion_no_conformidad])
            ->andFilterWhere(['like', 'fecha_pnc', $this->fecha_pnc])
            ->andFilterWhere(['like', 'proceso', $this->proceso]);

        return $dataProvider;
    }
}
