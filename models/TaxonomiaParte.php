<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "taxonomia_parte".
 *
 * @property int $id_estructura_arbol
 * @property int $id_taxonomia_1
 * @property int $id_taxonomia_2
 * @property int $id_taxonomia_3
 * @property int $id_taxonomia_5
 * @property int $id_taxonomia_6
 * @property int $id_taxonomia_7
 * @property int $id_taxonomia_8
 * @property int $id_taxonomia_9
 * @property int $id_taxonomia_10
 * @property int $id_taxonomia_11
 * @property int $id_taxonomia_12
 * @property int $id_taxonomia_13
 * @property int $id_taxonomia_14
 * @property int $id_taxonomia_15
 * @property int $id_taxonomia_16
 * @property int $id_taxonomia_17
 * @property int $id_taxonomia_18
 * @property int $id_taxonomia_19
 * @property int $id_taxonomia_20
 */
class TaxonomiaParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'taxonomia_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_estructura_arbol'], 'required'],
            [['id_estructura_arbol', 'id_taxonomia_1', 'id_taxonomia_2', 'id_taxonomia_3', 'id_taxonomia_5', 'id_taxonomia_6', 'id_taxonomia_7', 'id_taxonomia_8', 'id_taxonomia_9', 'id_taxonomia_10', 'id_taxonomia_11', 'id_taxonomia_12', 'id_taxonomia_13', 'id_taxonomia_14', 'id_taxonomia_15', 'id_taxonomia_16', 'id_taxonomia_17', 'id_taxonomia_18', 'id_taxonomia_19', 'id_taxonomia_20'], 'integer'],
            [['id_estructura_arbol'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_estructura_arbol' => 'Id Estructura Arbol',
            'id_taxonomia_1' => 'Id Taxonomia 1',
            'id_taxonomia_2' => 'Id Taxonomia 2',
            'id_taxonomia_3' => 'Id Taxonomia 3',
            'id_taxonomia_5' => 'Id Taxonomia 5',
            'id_taxonomia_6' => 'Id Taxonomia 6',
            'id_taxonomia_7' => 'Id Taxonomia 7',
            'id_taxonomia_8' => 'Id Taxonomia 8',
            'id_taxonomia_9' => 'Id Taxonomia 9',
            'id_taxonomia_10' => 'Id Taxonomia 10',
            'id_taxonomia_11' => 'Id Taxonomia 11',
            'id_taxonomia_12' => 'Id Taxonomia 12',
            'id_taxonomia_13' => 'Id Taxonomia 13',
            'id_taxonomia_14' => 'Id Taxonomia 14',
            'id_taxonomia_15' => 'Id Taxonomia 15',
            'id_taxonomia_16' => 'Id Taxonomia 16',
            'id_taxonomia_17' => 'Id Taxonomia 17',
            'id_taxonomia_18' => 'Id Taxonomia 18',
            'id_taxonomia_19' => 'Id Taxonomia 19',
            'id_taxonomia_20' => 'Id Taxonomia 20',
        ];
    }
}
