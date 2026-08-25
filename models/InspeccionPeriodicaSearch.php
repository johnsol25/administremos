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
class InspeccionPeriodicaSearch extends Alistamiento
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
		// echo "<pre>params = ";print_r($params);
		$clase_alistamiento = $params['busqueda_avanzada']['clase_alistamiento']?$params['busqueda_avanzada']['clase_alistamiento']:$params['clase_alistamiento'];

		$cond = '1=1 ';
		if($params['busqueda_avanzada']['id_activo']){
			$cond.= " AND alistamiento.id_activo=".$params['busqueda_avanzada']['id_activo'];
		}

		if($params['busqueda_avanzada']['id_inspeccion']){
			$cond.= " AND alistamiento.id_alistamiento=".$params['busqueda_avanzada']['id_inspeccion'];
		}

		if($params['busqueda_avanzada']['fecha_inicio']){
			$cond.= " AND CAST(alistamiento.fecha_reporte AS date) BETWEEN '".$params['busqueda_avanzada']['fecha_inicio']."' AND '".$params['busqueda_avanzada']['fecha_final']."'";
		}

		$cond_id_tipo_alistamiento = '';
		if($params['busqueda_avanzada']['id_inspeccion'])
			$cond_id_tipo_alistamiento = ' AND tipo_alistamiento.id_tipo_alistamiento = '.$params['busqueda_avanzada']['id_inspeccion'];
		
		if($params['id_tipo_alistamiento'])
			$cond_id_tipo_alistamiento = ' AND tipo_alistamiento.id_tipo_alistamiento ='.$params['id_tipo_alistamiento'];

        $query = Alistamiento::find()
            ->innerJoin('activo', 'activo.id_activo = alistamiento.id_activo')
            ->innerJoin('tipo_alistamiento', "tipo_alistamiento.id_tipo_alistamiento = alistamiento.id_tipo_alistamiento AND tipo_alistamiento.clase = '$clase_alistamiento' $cond_id_tipo_alistamiento")
            ->where($cond)
			->andWhere(['alistamiento.tipo' => 'SYSIP'])
            ->andWhere(['activo.id_version_pesv' => Yii::$app->user->identity->id_version_pesv]);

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

	public function seccionesFormulario($id_tipo_alistamiento=null){
        $array_secciones = [];
		$array_campos_opciones = [];

        //Se arma opciones menu
        $query = "
			SELECT 
				tipo_alistamiento.id_tipo_alistamiento
				, TRIM(tipo_alistamiento.nombre) AS tipo_alistamiento
				, campo.label AS nombre_campo
				, campo.id_campo
				, TRIM(campo.label) AS campo
				, campo.tipo_dato AS tipo_dato_campo
				, campo.validacion AS validacion_campo
				, cell_bootstrap AS cell_bootstrap_campo
				, elemento_menu_campo.obligatorio AS obligatorio_campo
				, elemento_menu_campo.salto AS salto_campo
				, elemento_menu_campo.visible AS visible_campo
				, campo.tipo_campo AS tipo_campo_campo
				, campo.texto_ayuda AS texto_ayuda_campo
				, campo.imagen AS imagen_campo
				, opcion.id_opcion
				, opcion.nombre AS texto_opcion
				, opcion.texto_ayuda AS texto_ayuda_opcion
				, opcion.imagen AS imagen_opcion
				, opcion.valor AS valor_opcion
			FROM tipo_alistamiento
			INNER JOIN tipo_alistamiento_campo ON tipo_alistamiento.id_tipo_alistamiento = tipo_alistamiento_campo.id_tipo_alistamiento and tipo_alistamiento_campo.activate = 1
			INNER JOIN elemento_menu_campo ON elemento_menu_campo.id_campo = tipo_alistamiento_campo.id_campo
			INNER JOIN campo ON campo.id_campo = tipo_alistamiento_campo.id_campo AND campo.activate = 1
			LEFT JOIN campo_opcion ON campo.id_campo = campo_opcion.id_campo
			LEFT JOIN opcion ON opcion.id_opcion = campo_opcion.id_opcion AND opcion.activate = 1
			WHERE tipo_alistamiento.id_tipo_alistamiento = $id_tipo_alistamiento and tipo_alistamiento.activate = 1
        ";
		// echo "<pre>".$query;
        $elementos = Yii::$app->db->createCommand($query)->queryAll();

        foreach ($elementos as $key => $value) {
			$array_campos_opciones[$value['id_tipo_alistamiento']][$value['id_campo']][$value['id_opcion']] = [
				'value_opcion' => $value['id_opcion'],
				'texto_opcion' => TRIM($value['texto_opcion']),
				'texto_ayuda_opcion' => $value['texto_ayuda_opcion'],
				'imagen_opcion' => $value['imagen_opcion'],
				'valor_opcion' => $value['valor_opcion'],
			];
        }
		
        foreach ($elementos as $key => $value) {
			$array_secciones[$value['id_tipo_alistamiento']]['nombre'] = $value['tipo_alistamiento'];
			$array_secciones[$value['id_tipo_alistamiento']]['campos'][$value['id_campo']] = [
				'texto_campo' => $value['campo'],
				'nombre_campo' => $value['nombre_campo'],
				'obligatorio_campo' => $value['obligatorio_campo'],
				'tipo_dato_campo' => $value['tipo_dato_campo'],
				'validacion_campo' => $value['validacion_campo'],
				'cell_bootstrap_campo' => $value['cell_bootstrap_campo'],
				'salto_campo' => $value['salto_campo'],
				'visible_campo' => $value['visible_campo'],
				'tipo_campo_campo' => $value['tipo_campo_campo'],
				'texto_ayuda_campo' => $value['texto_ayuda_campo'],
				'imagen_campo' => $value['imagen_campo'],
				'valor_campo' => null,
				'opciones' => $array_campos_opciones[$value['id_tipo_alistamiento']][$value['id_campo']]
			];
        }

		return $array_secciones;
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
