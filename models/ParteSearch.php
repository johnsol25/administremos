<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Parte;
use yii\db\Query;

/**
 * ParteSearch represents the model behind the search form of `app\models\Parte`.
 */
class ParteSearch extends Parte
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
        // $query = Parte::find();
        $query = (new Query())
        ->select("parte.id_parte, parte.nombre, parte.nombre_fabricante, parte.referencia_inteligente, parte.referencia_principal, parte.activate, documento.titulo, parte_parte_atributo.valor AS nroparte")
        ->from('parte')
        ->join('LEFT JOIN','documento','documento.id_parte = parte.id_parte AND documento.activate = 1 AND tipo = 50')
        ->join('LEFT JOIN','parte_parte_atributo','parte_parte_atributo.id_parte = parte.id_parte AND parte_parte_atributo.id_parte_atributo = 15');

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

        return $dataProvider;
    }
}
