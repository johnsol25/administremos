<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Parte;
use yii\db\Query;

/**
 * ParteInventarioSearch represents the model behind the search form of `app\models\Parte`.
 */
class ParteInventarioSearch extends Parte
{

	public $titulo; 
	public $nroparte; 

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'parte_id', 'unidad_medida_compra_id', 'cantidad_medida_compra', 'unidad_medida_adicional_id', 'cantidad_medida_adicional', 'grupo_inventario_id', 'codigo_barra_id', 'documento_id', 'id_empresa', 'usuario_id', 'activate', 'id_estructura_arbol', 'is_activo'], 'integer'],
            [['codigo', 'referencia_principal', 'referencia_inteligente', 'nombre', 'nombre_fabricante', 'fecha_creacion','titulo','nroparte'], 'safe'],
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

		// Agregar condicional si se filtra por bodega
		$cond = '1=1';
		if($params['ParteInventarioSearch']['id_bodega']){
			$array_activos_bodega = [];
			$Bodega = Bodega::findOne([$params['ParteInventarioSearch']['id_bodega']]);
			if($Bodega->attributes['id_arbol'] == 1){
				$activos = explode(',', (new Consultas)->hijosNodo('ACTIVO', $Bodega->attributes['id_estructura_arbol'])['ids']);
				foreach($activos AS $id_estructura_arbol){
					$array_activos_bodega[] = Activo::findOne(['id_estructura_arbol' => $id_estructura_arbol])->id_parte;
				}
			}else{
				$BodegaActivo = BodegaActivo::find()
					// ->select('id_activo')
					->where('id_bodega=:id_bodega AND activate=:activate', [':id_bodega' => $params['ParteInventarioSearch']['id_bodega'], ':activate' => 1])
				->All();
				// echo "<pre>";print_r($BodegaActivo);
				if($BodegaActivo){
					foreach($BodegaActivo AS $key2 => $data2){
						// echo "<pre>";print_r($data2->activo->id_parte);die;
						if($data2->activo->id_parte){
							$array_activos_bodega[] = $data2->activo->id_parte;
						}else{
							$array_activos_bodega[] = Activo::findOne([$data2->id_activo])->id_parte;
						}
					}
				}else{
				}
			}
// echo "<pre>array_activos_bodega = ";print_r($array_activos_bodega);
			$query = (new Query())
				->distinct()
				->select("movimientos_inventario.id_parte")
				->from('movimientos_inventario')
				->where("id_bodega=:id_bodega",[':id_bodega' => $params['ParteInventarioSearch']['id_bodega']]);
			foreach($query->all() AS $data4){
				$array_activos_bodega[] = $data4['id_parte'];
			}
// echo "<pre>array_activos_bodega = ";print_r($array_activos_bodega);
			$array_activos_bodega = implode(',', array_unique($array_activos_bodega));

			if($array_activos_bodega){
				$cond = "parte.id_parte IN ($array_activos_bodega)";
			}else{
				// $parametros_busqueda = $params['ParteInventarioSearch'];
				// unset($parametros_busqueda['id_bodega']);
				// $busqueda = 'N';
				// foreach($parametros_busqueda AS $value){
					// if($value)
						// $busqueda = 'S';
				// }

				// if(!$array_activos_bodega && $busqueda=='S'){
					$cond = '1=2';
				// }
			}
		}

        $query = (new Query())
        ->select("
			parte.id_parte, 
			parte.nombre, 
			parte.nombre_fabricante, 
			parte.referencia_inteligente, 
			parte.referencia_principal, 
			parte.activate, 
			documento.titulo, 
			parte_parte_atributo.valor AS nroparte,
			(CASE WHEN parte.id_parte = ".(isset($params['ParteInventarioSearch']['or']['id_parte'])?$params['ParteInventarioSearch']['or']['id_parte']:-1)." THEN 1 ELSE 0 END) AS nueva_parte
		")
        ->from('parte')
        ->join('LEFT JOIN','documento','documento.id_parte = parte.id_parte AND documento.activate = 1 AND tipo = 50')
        ->join('LEFT JOIN','parte_parte_atributo','parte_parte_atributo.id_parte = parte.id_parte AND parte_parte_atributo.id_parte_atributo = 15')
		->where($cond);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id_parte' => SORT_DESC,
                ],
                'attributes' => ['id_parte','nombre','nombre_fabricante','referencia_inteligente','referencia_principal','activate','titulo','nroparte']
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
            'parte.id_parte' => $this->id_parte,
            'parte.parte_id' => $this->parte_id,
            'parte.unidad_medida_compra_id' => $this->unidad_medida_compra_id,
            'parte.cantidad_medida_compra' => $this->cantidad_medida_compra,
            'parte.unidad_medida_adicional_id' => $this->unidad_medida_adicional_id,
            'parte.cantidad_medida_adicional' => $this->cantidad_medida_adicional,
            'parte.grupo_inventario_id' => $this->grupo_inventario_id,
            'parte.codigo_barra_id' => $this->codigo_barra_id,
            'parte.documento_id' => $this->documento_id,
            'parte.id_empresa' => $this->id_empresa,
            'parte.usuario_id' => $this->usuario_id,
            'parte.fecha_creacion' => $this->fecha_creacion,
            'parte.activate' => $this->activate,
            'parte.id_estructura_arbol' => $this->id_estructura_arbol,
            'parte.is_activo' => $this->is_activo,
        ]);

        $query->andFilterWhere(['like', 'parte.codigo', $this->codigo])
            ->andFilterWhere(['like', 'parte.referencia_principal', $this->referencia_principal])
            ->andFilterWhere(['like', 'parte.referencia_inteligente', $this->referencia_inteligente])
            // ->andFilterWhere(['like', 'parte.nombre', $this->nombre])
            ->andFilterWhere(['like', 'parte.nombre_fabricante', TRIM($this->nombre_fabricante)])
            ->andFilterWhere(['like', 'documento.titulo', $this->titulo])
            ->andFilterWhere(['like', 'parte_parte_atributo.valor', $this->nroparte]);

		// Agregar funcionalidad de busqueda para varios parametros separados por % en el campo nombre segun la empresa.
		$data_search = explode('%',$this->nombre);
		foreach($data_search AS $data){
			$query->andFilterWhere(['like', 'parte.nombre', $data]);
		}

		// Agregar a la busqueda la parte seleccionada desde el boton agregar parte
		if($params['ParteInventarioSearch']['or']){
			$id_parte = $params['ParteInventarioSearch']['or']['id_parte'];
			// $id_parte_activo = Activo::findOne(['id_parte' => $id_parte])->attributes['id_parte'];

			$query->orFilterWhere([
				'and',
				['=', 'parte.id_parte', $id_parte],
				// ['IN', 'parte.id_parte', ($id_parte_activo?$id_parte_activo:-1)]
			]);
		}

        return $dataProvider;
    }
}
