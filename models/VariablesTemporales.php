<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "variables_temporales".
 *
 * @property string $nombre_variable
 * @property string $valor
 */
class VariablesTemporales extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'variables_temporales';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre_variable', 'valor'], 'required'],
            [['valor'], 'string'],
            [['nombre_variable'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'nombre_variable' => 'Nombre Variable',
            'valor' => 'Valor',
        ];
    }
}
