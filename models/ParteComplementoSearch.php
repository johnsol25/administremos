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
class ParteComplementoSearch extends Parte
{
	public $tipo;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'parte_id', 'is_activo'], 'integer'],
            [['codigo',  'referencia_inteligente', 'nombre', 'tipo'], 'safe'],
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
        $query1 = (new Query())		
		->select(['id_parte' => new \yii\db\Expression("CONCAT('P-',parte.id_parte)")])
        ->addselect("parte.nombre, parte.referencia_inteligente")
		->addselect(['tipo' => new \yii\db\Expression("'P'")])
        ->from('parte')
		->andFilterWhere(['=', 'activate', "1"]);

        $query2 = (new Query())		
		->select(['id_parte' => new \yii\db\Expression("CONCAT('C-',complemento.id_complemento)")])
        ->addselect("complemento.nombre, complemento.codigo AS referencia_inteligente")
		->addselect(['tipo' => new \yii\db\Expression("'C'")])
        ->from('complemento')
		->andFilterWhere(['=', 'activate', "1"]);

		$query = (new \yii\db\Query())
		->from(['total' => $query1->union($query2)])
		->orderBy(['nombre' => SORT_ASC]);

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
                'attributes' => ['id_parte','nombre', 'referencia_inteligente', 'tipo']
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // // grid filtering conditions
        $query->andFilterWhere(['like', 'total.referencia_inteligente', $this->referencia_inteligente])
			->andFilterWhere(['like', 'total.nombre', $this->nombre])
			->andFilterWhere(['=', 'total.tipo', $this->tipo]);

        return $dataProvider;
    }
}
