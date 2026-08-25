<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\DocumentoDocumentoExterno;
use yii\db\Query;

/**
 * DocumentoDocumentoExternoSearch represents the model behind the search form of `app\models\DocumentoDocumentoExterno`.
 */
class DocumentoDocumentoExternoSearch extends DocumentoDocumentoExterno
{
	public $documento;
	public $norma_iso;
	public $tipo_documento_sig;
	public $id_tipo_documento_sig;
	public $edicion;
	public $fecha_edicion;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_documento_documento_externo', 'id_documento_externo', 'usuario_id', 'activate'], 'integer'],
            [['codigo', 'nombre', 'documento', 'norma_iso', 'tipo_documento_sig', 'edicion', 'descripcion', 'id_tipo_documento_sig', 'fecha_vencimiento', 'fecha_creacion', 'fecha_edicion'], 'safe'],
			[['documento', 'norma_iso', 'tipo_documento_sig', 'fecha_edicion', 'fecha_vencimiento'], 'string'],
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
		$cond = "";
		if($params['id_tipo_documento_sig'])
			$cond = "tipo_documento_sig.id_tipo_documento_sig = ".$params['id_tipo_documento_sig'];
		//echo "<pre>";print_r($cond);die;
		$query = (new Query())
		->SELECT([
			'id_documento_documento_externo' => 'documento_documento_externo.id_documento_documento_externo',
			'id_tipo_documento_sig' => 'tipo_documento_sig.id_tipo_documento_sig',
			'tipo_documento_sig' => 'tipo_documento_sig.nombre',
			'documento' => 'documento_externo.nombre',
			'norma_iso' => 'norma_iso.nombre',
			'nombre' => 'documento_documento_externo.nombre',
			'descripcion' => 'documento_documento_externo.descripcion',
			'fecha_vencimiento' => 'documento_documento_externo.fecha_vencimiento',
			'edicion' => 'documento_externo.edicion',
			'fecha_edicion' => 'documento_externo.fecha_edicion',
			'texto_relacionado' => 'documento_externo.descripcion',
		])
		->FROM('documento_externo')
		->JOIN('INNER JOIN', 'tipo_documento_sig', 'tipo_documento_sig.id_tipo_documento_sig = documento_externo.id_tipo_documento_sig AND tipo_documento_sig.activate = 1 AND '. $cond)
		->JOIN('LEFT JOIN', 'documento_documento_externo', 'documento_externo.id_documento_externo = documento_documento_externo.id_documento_externo and documento_documento_externo.activate = 1 AND documento_externo.id_clasificacion='.$params['id_clasificacion']
		)
		->JOIN('LEFT JOIN', 'norma_iso', 'documento_externo.id_norma_iso = norma_iso.id_norma_iso AND norma_iso.activate = 1')
		->JOIN('INNER JOIN', 
			'documento_externo_area', 
			'documento_externo_area.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_area.activate = 1 AND documento_externo_area.id_area = '.$params['id_area']
		)
		->JOIN('INNER JOIN', 
			'documento_externo_perfil', 
			'documento_externo_perfil.id_documento_externo = documento_externo.id_documento_externo AND documento_externo_perfil.activate = 1 AND documento_externo_perfil.id_perfil = '.Yii::$app->user->identity->id_perfil
		)
		->WHERE('documento_externo.activate = 1 AND documento_externo.id_clasificacion = '.$params['id_clasificacion']);
		
		//->WHERE('documento_externo.activate = 1 AND '. $cond);
		

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
			'sort' => [
				'attributes' => [
					'id_documento_documento_externo' => [
						'asc' => ['id_documento_documento_externo' => SORT_ASC,],
						'desc' => ['id_documento_documento_externo' => SORT_DESC,],
					],
					'id_tipo_documento_sig' => [
						'asc' => ['id_tipo_documento_sig' => SORT_ASC,],
						'desc' => ['id_tipo_documento_sig' => SORT_DESC,],
					],
					'tipo_documento_sig' => [
						'asc' => ['tipo_documento_sig' => SORT_ASC,],
						'desc' => ['tipo_documento_sig' => SORT_DESC,],
					],
					'documento' => [
						'asc' => ['documento' => SORT_ASC,],
						'desc' => ['documento' => SORT_DESC,],
					],	
					'norma_iso' => [
						'asc' => ['norma_iso' => SORT_ASC,],
						'desc' => ['norma_iso' => SORT_DESC,],
					],
					'descripcion' => [
						'asc' => ['descripcion' => SORT_ASC,],
						'desc' => ['descripcion' => SORT_DESC,],
					],
					'fecha_vencimiento' => [
						'asc' => ['fecha_vencimiento' => SORT_ASC,],
						'desc' => ['fecha_vencimiento' => SORT_DESC,],
					],
					'edicion' => [
						'asc' => ['edicion' => SORT_ASC,],
						'desc' => ['edicion' => SORT_DESC,],
					],
					'fecha_edicion' => [
						'asc' => ['fecha_edicion' => SORT_ASC,],
						'desc' => ['fecha_edicion' => SORT_DESC,],
					],
				],
			],

            'pagination'=>array(
                'params' => [
					'page' => $params['page'],
					'clasificacion' => $params['id_clasificacion'],
					'area' => $params['id_area'],
					'tipodocumento' => $params['id_tipo_documento_sig'],
				],
            ),
        ]);	


        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;

        }
	
        // $query->andFilterWhere(['like', 'tipo_documento_sig.nombre', trim($this->tipo_documento_sig)]);	
        $query->andFilterWhere(['like', 'documento_externo.nombre', trim($this->documento)]);
        $query->andFilterWhere(['like', 'norma_iso.nombre', trim($this->norma_iso)]);		
		//$query->andFilterWhere(['like', 'documento_documento_externo.nombre', trim($this->nombre)]);
		$query->andFilterWhere(['like', 'documento_documento_externo.descripcion', trim($this->descripcion)]);
        $query->andFilterWhere(['like', 'documento_documento_externo.fecha_vencimiento', trim($this->fecha_vencimiento)]);
        $query->andFilterWhere(['like', 'documento_externo.edicion', trim($this->edicion)]);
        $query->andFilterWhere(['like', 'documento_externo.fecha_edicion', trim($this->fecha_edicion)]);

        return $dataProvider;
    }

}
