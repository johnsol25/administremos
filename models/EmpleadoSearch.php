<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Empleado;
use yii\db\Query;

/**
 * EmpleadoSearch represents the model behind the search form of `app\models\Empleado`.
 */
class EmpleadoSearch extends Empleado
{
	public $cargo;
	public $area;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'nro_identificacion', 'telefono', 'usuario_id', 'activate', 'id_genero', 'id_categoria_licencia', 'id_grupo_trabajo', 'id_tipo_contrato', 'id_padrino'], 'integer'],
            [['codigo', 'tipo_identificacion', 'foto', 'nombre', 'apellido', 'cargo', 'area', 'direccion', 'fecha_nacimiento', 'correo_electronico', 'acciones_seguridad_vial', 'fecha_ingreso', 'fecha_retiro', 'fecha_creacion'], 'safe'],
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
        $query = Empleado::find()
			->leftJoin('empleado_cargo','empleado_cargo.id_empleado = empleado.id_empleado')
			->leftJoin('cargo', 'cargo.id_cargo = empleado_cargo.id_cargo')
			->leftJoin('area', 'area.id_area = cargo.id_area')
			;

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
			'sort' => [
				'attributes' => [
					'codigo' => [
						'asc' => ['empleado.codigo' => SORT_ASC,],
						'desc' => ['empleado.codigo' => SORT_DESC,],
					],
					'nro_identificacion' => [
						'asc' => ['empleado.nro_identificacion' => SORT_ASC,],
						'desc' => ['empleado.nro_identificacion' => SORT_DESC,],
					],
					'nombre' => [
						'asc' => ['empleado.nombre' => SORT_ASC,],
						'desc' => ['empleado.nombre' => SORT_DESC,],
					],
					'apellido' => [
						'asc' => ['empleado.apellido' => SORT_ASC,],
						'desc' => ['empleado.apellido' => SORT_DESC,],
					],
					'activate' => [
						'asc' => ['empleado.activate' => SORT_ASC,],
						'desc' => ['empleado.activate' => SORT_DESC,],
					],
					'cargo' => [
						'asc' => ['cargo.nombre' => SORT_ASC,],
						'desc' => ['cargo.nombre' => SORT_DESC,],
					],
					'area' => [
						'asc' => ['area.nombre' => SORT_ASC,],
						'desc' => ['area.nombre' => SORT_DESC,],
					],
				]
			]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_empleado' => $this->id_empleado,
            'nro_identificacion' => $this->nro_identificacion,
            'telefono' => $this->telefono,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'fecha_ingreso' => $this->fecha_ingreso,
            'fecha_retiro' => $this->fecha_retiro,
            'usuario_id' => $this->usuario_id,
            'fecha_creacion' => $this->fecha_creacion,
            'empleado.activate' => $this->activate,
            'id_genero' => $this->id_genero,
            'id_categoria_licencia' => $this->id_categoria_licencia,
            'acciones_seguridad_vial' => $this->acciones_seguridad_vial,
            'id_grupo_trabajo' => $this->id_grupo_trabajo,
            'id_tipo_contrato' => $this->id_tipo_contrato,
            'empleado.id_empresa' => Yii::$app->user->identity->id_empresa,
            'id_padrino' => $this->id_padrino,
        ]);

        $query->andFilterWhere(['like', 'empleado.codigo', $this->codigo])
            ->andFilterWhere(['like', 'tipo_identificacion', $this->tipo_identificacion])
            ->andFilterWhere(['like', 'foto', $this->foto])
            ->andFilterWhere(['like', 'empleado.nombre', $this->nombre])
            ->andFilterWhere(['like', 'apellido', $this->apellido])
            ->andFilterWhere(['like', 'cargo.nombre', $this->cargo])
            ->andFilterWhere(['like', 'area.nombre', $this->area])
            ->andFilterWhere(['like', 'direccion', $this->direccion])
            ->andFilterWhere(['like', 'correo_electronico', $this->correo_electronico])
            ->andFilterWhere(['like', 'acciones_seguridad_vial', $this->acciones_seguridad_vial])
            ->andFilterWhere(['like', 'empleado.activate', $this->activate]);
            if(isset ($this->fecha_vencimiento_licencia)&&$this->fecha_vencimiento_licencia!=''){ //you dont need the if function if yourse sure you have a not null date
                $date_explode=explode(" - ",$this->fecha_vencimiento_licencia);
                $date1=trim($date_explode[0]);
                $date2=trim($date_explode[1]);
                $query->andFilterWhere(['between','fecha_vencimiento_licencia',$date1,$date2]);
            }
        return $dataProvider;
    }

    public function vencimientos($dias_anticipacion = null){
        $cond_anticipacion = '';
        if(isset($dias_anticipacion)){
            $cond_anticipacion = 'AND date_add(doc.fecha_vencimiento, INTERVAL -'.$dias_anticipacion .' DAY) <= CURRENT_DATE()';
			$cond_anticipacion1 = 'AND date_add(ultimo.fecha_vencimiento, INTERVAL -'.$dias_anticipacion .' DAY) <= CURRENT_DATE()';
		}

        $query = (new Query())
            ->select([
                'codigo' => 'empl.codigo',
                'nro_identificacion' => 'empl.nro_identificacion',
                'nombre' => "CONCAT(empl.nombre,' ', empl.apellido)",
                'clase_documento' => "(CASE WHEN tipo = 1 THEN 'Licencia conducción' WHEN tipo = 2 THEN 'Examén teorico' WHEN tipo = 3 THEN 'Examén práctico' WHEN tipo = 4 THEN 'Examén médico' END)",
                'descripcion' => 'doc.descripcion',
                'fecha_vencimiento' => 'doc.fecha_vencimiento',
                'alerta' =>  "CASE WHEN date_add(doc.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
                WHEN date_add(doc.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
                WHEN date_add(doc.fecha_vencimiento, INTERVAL -".$dias_anticipacion." DAY) <= CURRENT_DATE() THEN 'yellow'
                END",
            ])
            ->from('empleado AS empl')
            ->join('INNER JOIN', 'documento AS doc', 'doc.id_empleado = empl.id_empleado AND doc.activate = 1 AND tipo IN (1,2,3,4) '.$cond_anticipacion)
            ->andFilterWhere(['=', 'empl.activate', 1])
            ->andFilterWhere(['=', 'empl.id_empresa', Yii::$app->user->identity->id_empresa])
            ->orderBy('doc.fecha_vencimiento');
			
		$result = $query->all();

		$query = "
			SELECT 
				ultimo.codigo,
				ultimo.nro_identificacion,
				ultimo.nombre,
				ultimo.documento AS clase_documento,
				documento.descripcion,
				ultimo.fecha_vencimiento,
				CASE WHEN date_add(ultimo.fecha_vencimiento, INTERVAL 0 DAY) <= CURRENT_DATE() THEN 'red'
				WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -8 DAY) <= CURRENT_DATE() THEN 'orange'
				WHEN date_add(ultimo.fecha_vencimiento, INTERVAL -15 DAY) <= CURRENT_DATE() THEN 'yellow'
				END AS alerta
			FROM (
				SELECT 
					emp.id_empleado,  
					emp.codigo,
					emp.nro_identificacion,
					CONCAT(emp.nombre,' ', emp.apellido) AS nombre,  
					clase_documento.id_clase_documento,
					clase_documento.nombre AS documento,
					MAX(doc.fecha_vencimiento) AS fecha_vencimiento
				FROM empleado AS emp 
				INNER JOIN documento AS doc ON doc.id_empleado = emp.id_empleado AND doc.activate = 1 AND tipo IN (9) AND doc.fecha_vencimiento IS NOT NULL
				LEFT JOIN clase_documento ON clase_documento.id_clase_documento = doc.id_clase_documento
				WHERE (emp.activate = 1) AND (emp.id_empresa = '". Yii::$app->user->identity->id_empresa."')
				GROUP BY 1,2,3,4,5,6
			) AS ultimo
			INNER JOIN documento ON documento.tipo = 9 AND ultimo.id_empleado = documento.id_empleado AND ultimo.id_clase_documento = documento.id_clase_documento 
			  AND ultimo.fecha_vencimiento = documento.fecha_vencimiento
			WHERE 1=1 $cond_anticipacion1
		";

		$result1 = Yii::$app->db->createCommand($query)->queryAll();
		$resultado = array_merge($result, $result1);
		return $resultado;
    }

    public function reportes(){
        $query = "
            SELECT 
                emp.id_empleado,  
                emp.codigo,
                emp.nro_identificacion,
                CONCAT(emp.nombre,' ', emp.apellido) AS nombre,  
                (CASE 
                    WHEN tipo = 1 THEN 'Licencia conducción' 
                    WHEN tipo = 2 THEN 'Examén teorico'
                    WHEN tipo = 3 THEN 'Examén práctico' 
                    WHEN tipo = 4 THEN 'Examén médico' 
                    ELSE clas_doc.nombre
                    END
                ) AS clase_documento ,
                doc.descripcion AS descripcion,
                doc.fecha_vencimiento AS fecha_vencimiento
            FROM empleado AS emp 
            INNER JOIN documento AS doc ON doc.id_empleado = emp.id_empleado AND doc.activate = 1
            LEFT JOIN clase_documento AS clas_doc ON clas_doc.id_clase_documento = doc.id_clase_documento
            WHERE (emp.activate = 1) AND (emp.id_empresa = ".Yii::$app->user->identity->id_empresa.")
            GROUP BY doc.id_documento 
        ";

        $resultado = Yii::$app->db->createCommand($query)->queryAll();
        // echo "<pre>2 ";print_r($result);die;

        return $resultado;
    }

}
