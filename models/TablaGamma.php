<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tabla_gamma".
 *
 * @property int $id_tabla_gamma
 * @property double $valor
 * @property double $gamma
 */
class TablaGamma extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tabla_gamma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['valor', 'gamma'], 'required'],
            [['valor', 'gamma'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tabla_gamma' => 'Id Tabla Gamma',
            'valor' => 'Valor',
            'gamma' => 'Gamma',
        ];
    }
}
