<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Prueba;
use yii\db\Query;


/**
 * PruebaSearch represents the model behind the search form of `app\models\Prueba`.
 */
class PruebaSearch extends Prueba
{
	public $prueba;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_prueba', 'codigo', 'id_evaluador', 'identificacion_evaluador', 'id_evaluado', 'identificacion_evaluado', 'id_empresa', 'id_definicion_prueba', 'calificacion', 'usuario_id', 'activate','id_tipo_prueba'], 'integer'],
            [['tipo_prueba', 'prueba', 'nombre_evaluador', 'apellido_evaluador', 'lugar_expedicion', 'id_categoria_licencia', 'fecha_validez_licencia', 'nombre_evaluado', 'apellido_evaluado', 'genero', 'fecha_nacimiento', 'correo_electronico', 'grupo_trabajo', 'fecha_realizacion', 'estado_prueba', 'firma_evaluado', 'firma_evaluador', 'observacion', 'fecha_creacion'], 'safe'],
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
        if($params['id_persona']){
            $cond = 'prueba.id_evaluado = '.$params['id_persona'].' AND ';
        }else{
            $cond='';
        }
        if(!empty($params['params_busqueda'])){
            foreach ($params['params_busqueda'] as $key => $value) {
                if($value){
                    if($key=='fecha_inicio' || $key=='fecha_final'){
                        if($key == 'fecha_inicio' && $value)
                            $cond.= "prueba.fecha_realizacion >= '".$value."' AND ";
                        if($key == 'fecha_final' && $value)
                            $cond.= "prueba.fecha_realizacion <= '".$value."' AND ";
                    }elseif($key=='id_form'){
                        $cond.='';
                    }else{
                        if($key == 'id_evaluado')
                            $key = 'prueba.'.$key;
                        if($key == 'id_evaluador')
                            $key = 'prueba.'.$key;
                        if($key == 'grupo_trabajo')
                            $key = 'prueba.'.$key;
                        if($key == 'tipo_prueba')
                            $key = 'prueba.'.$key;
                        if($key == 'estado_prueba')
                            $key = 'prueba.'.$key;
                        $cond.= $key ." = '".$value."' AND ";
                    }
                }
            }
        }

        $cond = TRIM($cond, ' AND ');
        $subquery=(new Query())
        ->SELECT([
            'id_evaluado' =>'id_evaluado',
            'pruebas' => "GROUP_CONCAT(id_prueba, '')"
        ])
        ->FROM('prueba') 
        ->Where(['=', 'prueba.activate', 1])
        ->andWhere(['IN','prueba.id_tipo_prueba',[1,3]])
        ->andWhere(['>=', 'prueba.calificacion', Yii::$app->params['calificacion_limite']])
        ->groupBy('prueba.id_evaluado');

        $query = (new Query())
        ->SELECT([
            'id_prueba' => 'prueba.id_prueba',
            'tipo_prueba' => 'prueba.tipo_prueba',
            'id_tipo_prueba' => 'prueba.id_tipo_prueba',
			'prueba' => 'definicion_prueba.nombre',
            'grupo_trabajo' => 'prueba.grupo_trabajo',
            'estado_prueba' => 'prueba.estado_prueba',
            'codigo' =>'prueba.codigo',
            'id_evaluador' => 'prueba.id_evaluador',
            'identificacion_evaluador' => 'prueba.identificacion_evaluador',
            'id_evaluado' => 'prueba.id_evaluado',
            'identificacion_evaluado' =>'prueba.identificacion_evaluado',
            'fecha_validez_licencia' => 'prueba.fecha_validez_licencia',
            'fecha_nacimiento' => 'prueba.fecha_nacimiento',
            'id_empresa' => 'prueba.id_empresa',
            'id_definicion_prueba' => 'prueba.id_definicion_prueba',
            'fecha_realizacion' => 'prueba.fecha_realizacion',
            'calificacion' => 'prueba.calificacion',
            'usuario_id' =>'prueba.usuario_id',
            'activate' => 'prueba.activate',
            'fecha_creacion' => 'prueba.fecha_creacion',
            'evaluado' => "CONCAT(evaluado.nombre,' ',evaluado.apellido)",
            'evaluador' => "CONCAT(evaluador.nombre,' ',evaluador.apellido)",
            'certificado' => "LENGTH(certificado.pruebas) - LENGTH(REPLACE(certificado.pruebas, ',', ''))",
        ])

        ->FROM('prueba')
        ->JOIN('INNER JOIN', 'empleado AS evaluado', 'prueba.id_evaluado=evaluado.id_empleado')
        ->JOIN('INNER JOIN', 'empleado AS evaluador', 'prueba.id_evaluador=evaluador.id_empleado')
        ->JOIN('INNER JOIN', 'definicion_prueba', 'prueba.id_definicion_prueba=definicion_prueba.id_definicion_prueba')
        ->LEFTJOIN(['certificado'=>$subquery],'FIND_IN_SET(prueba.id_prueba,certificado.pruebas)')
        ->Where($cond) 
        ->Andwhere('prueba.id_empresa='.Yii::$app->user->identity->id_empresa)
        ->groupBy('prueba.id_prueba');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'codigo' => [
                        'asc' => ['codigo' => SORT_ASC,],
                        'desc' => ['codigo' => SORT_DESC,],
                    ],
                    'id_evaluado' => [
                        'asc' => ['id_evaluado' => SORT_ASC,],
                        'desc' => ['id_evaluado' => SORT_DESC,],
                    ],
                    'id_evaluador' => [
                        'asc' => ['id_evaluador' => SORT_ASC,],
                        'desc' => ['id_evaluador' => SORT_DESC,],
                    ],
                    'grupo_trabajo' => [
                        'asc' => ['grupo_trabajo' => SORT_ASC,],
                        'desc' => ['grupo_trabajo' => SORT_DESC,],
                    ],
                    'tipo_prueba' => [
                        'asc' => ['tipo_prueba' => SORT_ASC,],
                        'desc' => ['tipo_prueba' => SORT_DESC,],
                    ],
                    'prueba' => [
                        'asc' => ['prueba' => SORT_ASC,],
                        'desc' => ['prueba' => SORT_DESC,],
                    ],
                    'estado_prueba' => [
                        'asc' => ['estado_prueba' => SORT_ASC,],
                        'desc' => ['estado_prueba' => SORT_DESC,],
                    ],
                    'activate' => [
                        'asc' => ['activate' => SORT_ASC,],
                        'desc' => ['activate' => SORT_DESC,],
                    ],
                    'fecha_realizacion' => [
                        'asc' => ['fecha_realizacion' => SORT_ASC,],
                        'desc' => ['fecha_realizacion' => SORT_DESC,],
                    ],
                    'calificacion' => [
                        'asc' => ['calificacion' => SORT_ASC,],
                        'desc' => ['calificacion' => SORT_DESC,],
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
            'id_evaluador' => $this->id_evaluador,
            'prueba.id_evaluado' => $this->id_evaluado,
            'id_empresa' => $this->id_empresa,
            'id_definicion_prueba' => $this->id_definicion_prueba,
            'fecha_realizacion' => $this->fecha_realizacion,
            'calificacion' => $this->calificacion,
            'prueba.activate' => $this->activate,
        ]);

        $query
            ->andFilterWhere(['like', 'prueba.codigo', $this->codigo])
            ->andFilterWhere(['like', 'definicion_prueba.nombre', $this->prueba]);

        return $dataProvider;
    }


    public function resultadoPrueba($id_prueba){
        $array_tematicas = [];
        $query = '
            SELECT 
                id_tematica,
                tematica as nombre,
                peso_tematica,
                id_prueba,
                sum(peso_campo) as resultado_maximo,
                sum(calificacion) as resultado_obtenido
            FROM resultado_prueba_campo 
            WHERE id_prueba='.$id_prueba.'
            GROUP by id_tematica

        '; 
        $tematicas = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($tematicas as $key => $value) {
            $calificacion_tematica=0;
            $calificacion_obtenida=0;
			if($value['resultado_maximo'] == 0)
				$Porcentaje_cumplimiento=0;
			else
				$Porcentaje_cumplimiento=$value['resultado_obtenido']*100/$value['resultado_maximo'];

            $Total_tematica=$value['peso_tematica']*$Porcentaje_cumplimiento/100;

            $array_tematicas[$value['id_tematica']] = [
                'nombre' => $value['nombre'],
                'peso_tematica' => $value['peso_tematica'],
                'Total_tematica' => $Total_tematica,
                'Porcentaje_cumplimiento' => $Porcentaje_cumplimiento,
            ]; 
        }

        return $array_tematicas;
    }

    public function resultadoDetalle($id_prueba){
        $array_campos = [];
        $query = '
          
             SELECT 
               id_tematica,
               campo,
               valor,
               observacion,
               id_campo,
               calificacion,
               peso_campo,
               campo_obligatorio
            FROM resultado_prueba_campo AS resultado
            WHERE id_prueba='.$id_prueba.'
        '; 
        $Campos = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($Campos as $key => $value) {
            $array_campos[$value['id_campo']] = [
                'id_tematica' => $value['id_tematica'],
                'nombre' => $value['campo'],
                'valor' => $value['valor'],
                'calificacion' => $value['calificacion'],
                'observacion' => $value['observacion'],
                'peso' => $value['peso_campo'],
                'obligatorio' => $value['campo_obligatorio'],
            ]; 
        }
        return $array_campos;
    }

    public function Certificado($id_evaluado,$calificacion_min){
        $array_pruebas = [];
        $array_vacio = [];
        $registros=0;

        $query = '
           SELECT*  
            FROM prueba
            WHERE activate = 1
            AND id_evaluado = '.$id_evaluado.'
            AND calificacion >= '.$calificacion_min.'
            AND id_tipo_prueba IN (1,3)
        '; 

        $Pruebas = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($Pruebas as $key => $value) {
            $registros=$registros+1;
            $array_pruebas[$value['id_prueba']] = [
                'tipo_prueba' => $value['tipo_prueba'],
                'identificacion_evaluado' => $value['identificacion_evaluado'],
                'nombre_evaluado' => $value['nombre_evaluado'],
                'apellido_evaluado' => $value['apellido_evaluado'],
                'empresa_evaluado' => $value['grupo_trabajo'],
                'estado_prueba' => $value['estado_prueba'],
                'calificacion' => $value['calificacion'],
                'empresa_evaluado' => $value['grupo_trabajo'],
            ]; 
        }

        if($registros==2){
            return $array_pruebas; 
        }else{
            return $array_vacio;
        }        
    }
}
