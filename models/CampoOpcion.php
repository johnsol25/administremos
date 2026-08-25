<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo_opcion".
 *
 * @property int $id_campo
 * @property int $id_opcion
 * @property int $campo_padre_id
 * @property int $opcion_padre_id
 *
 * @property Campo $campo
 * @property Opcion $opcion
 */
class CampoOpcion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo_opcion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_campo', 'id_opcion', 'campo_padre_id', 'opcion_padre_id', 'opcion_correcta'], 'required'],
            [['id_campo', 'id_opcion', 'campo_padre_id', 'opcion_padre_id', 'opcion_correcta'], 'integer'],
            [['id_campo', 'id_opcion'], 'unique', 'targetAttribute' => ['id_campo', 'id_opcion']],
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['id_opcion'], 'exist', 'skipOnError' => true, 'targetClass' => Opcion::className(), 'targetAttribute' => ['id_opcion' => 'id_opcion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo' => 'Id Campo',
            'id_opcion' => 'Id Opción',
            'campo_padre_id' => 'Campo Padre',
            'opcion_padre_id' => 'Opción Padre',
            'opcion_correcta' => 'Opción correcta',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampo()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOpcion()
    {
        return $this->hasOne(Opcion::className(), ['id_opcion' => 'id_opcion']);
    }
}
