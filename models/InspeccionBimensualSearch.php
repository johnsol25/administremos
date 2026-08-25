<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Alistamiento;
use yii\db\Query;
/**
 * AlistamientoSearch represents the model behind the search form of `app\models\Alistamiento`.
 */
class InspeccionBimensualSearch extends Alistamiento
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alistamiento', 'usuario_id', 'activate', 'id_activo', 'id_pregunta', 'nro_revision'], 'integer'],
            [['fecha_reporte', 'novedad', 'instruccion_recibida', 'fecha_reparacion', 'fecha_creacion', 'codigo', 'placa'], 'safe'],
            [['Kilometraje', 'combustible'], 'number'],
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
        $cond = "alistamiento.id_activo IN (
            select id_activo from empleado_activo 
            where id_empleado = ".Yii::$app->user->identity->empleado_id." and activate = 1
			UNION ALL
            -- Todos si el perfil tiene asignado el permiso de ver todas las revisiones
            select id_activo from activo where activo.id_version_pesv = ".Yii::$app->user->identity->id_version_pesv." AND ".(isset($params['permisos']['26'])?'1=1':'1=0')."

        )";

		if($params['id_tipo_alistamiento'])
			$cond.= " AND alistamiento.id_tipo_alistamiento = ".$params['id_tipo_alistamiento'];

        $query = Alistamiento::find()
            ->innerJoinWith('activo', 'activo.id_activo = alistamiento.id_activo')
            ->where($cond)
            ->andWhere(['alistamiento.tipo' => 'SYSIB'])
            ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv]);



  // 'alterno' => '(select codigo_alterno from activo where id_activo = '.$this->id_activo.')'

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['key_firebase'=>SORT_DESC]],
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
            'id_alistamiento' => $this->id_alistamiento,
            // 'fecha_reporte' => $this->fecha_reporte,
            'cast(fecha_reporte as date)' => $this->fecha_reporte,
            'Kilometraje' => $this->Kilometraje,
            'combustible' => $this->combustible,
            'fecha_reparacion' => $this->fecha_reparacion,
            'usuario_id' => $this->usuario_id,
            'cast(alistamiento.fecha_creacion as date)' => $this->fecha_creacion,
            // 'activate' => $this->activate,
            'alistamiento.activate' => 1,
            'id_activo' => $this->id_activo,
            'id_pregunta' => $this->id_pregunta,
            'nro_revision' => $this->nro_revision,
        ]);

        $query->andFilterWhere(['like', 'novedad', $this->novedad])
            ->andFilterWhere(['like', 'instruccion_recibida', $this->instruccion_recibida])
            ->andFilterWhere(['like', 'alistamiento.codigo', $this->codigo])
            ->andFilterWhere(['like', 'alistamiento.placa', $this->placa]);

        return $dataProvider;
    }

    // Se exporta la revision a PDF
    public function QueryAlistamiento($nro_revision=null, $fuente=null){
        $cond_descartar='';
        if(!isset($nro_revision)){
            $cond_descartar = ' AND ali.id_alistamiento NOT IN (select id_alistamiento from tarea where id_alistamiento is not null)';
        }

        if($nro_revision == 'null')$nro_revision = null;

        $sin_novedad = '';
        if(isset($fuente)){
            $sin_novedad = " AND trim(ali.novedad) <> 'Revision Sin Novedad.'";
        }

        $query = (new Query())
            ->select([
                'nro_revision' => 'nro_revision',
                'fecha_creacion' => 'ali.fecha_reporte',
                'fecha_reporte' => 'cast(ali.fecha_reporte as date)',
                'id_activo' => 'ali.id_activo',
                'codigo_activo' => 'UPPER(ali.codigo)',
                'placa' => 'UPPER(ali.placa)',
                'Kilometraje' => 'ali.Kilometraje',
                'combustible' => 'ali.combustible',
                // 'novedad' => 'ali.novedad',
                'novedad' => "CONCAT(CASE WHEN campo.label IS NULL THEN '' ELSE campo.label END,' ',ali.novedad)",
                'observaciones' => "(CASE WHEN ali.instruccion_recibida = 'NULL' THEN '' ELSE ali.instruccion_recibida END)",
                'id_alistamiento' => 'ali.id_alistamiento',
                'id_pregunta' => 'id_pregunta',
                'empleado' => "UPPER(CONCAT(emp.nombre,' ',emp.apellido))",
                'tipo' => 'ali.tipo',
            ])
            ->from('alistamiento AS ali')
            ->join('INNER JOIN', 'activo AS act', 'act.id_activo = ali.id_activo AND act.id_version_pesv='.Yii::$app->user->identity->id_version_pesv.$cond_descartar.$sin_novedad)
            ->join('INNER JOIN', 'usuario_empleado AS usu_emp', 'usu_emp.id = ali.usuario_id')

            ->join('LEFT JOIN', '(
                SELECT cam.label, cam_opc.id_opcion FROM campo_opcion AS cam_opc
                INNER JOIN campo AS cam ON cam.id_campo = cam_opc.id_campo AND cam_opc.id_campo IN (
                    select id_campo from elemento_menu_campo 
                    WHERE id_version_pesv = '.Yii::$app->user->identity->id_version_pesv.'
                )
            ) AS campo ON campo.id_opcion = ali.id_pregunta')

            ->join('INNER JOIN', 'empleado AS emp', 'emp.id_empleado = usu_emp.id_empleado AND emp.id_empresa='.Yii::$app->user->identity->id_empresa)
            ->andWhere(['not', ['ali.activate' => 0]])
            ->andFilterWhere(['=', 'ali.nro_revision', $nro_revision])
            // ->groupBy('tar_teo.complemento');
            ->orderBy('ali.nro_revision');
        return $query->all();
    }
}
