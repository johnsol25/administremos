<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo_cargo".
 *
 * @property int $id_campo
 * @property int $id_cargo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Campo $campo
 * @property Cargo $cargo
 */
class CampoCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_campo', 'id_cargo', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_campo', 'id_cargo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_campo', 'id_cargo', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_campo', 'id_cargo', 'fecha_creacion', 'activate']],
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['id_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['id_cargo' => 'id_cargo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo' => 'Id Campo',
            'id_cargo' => 'Id Cargo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
    public function getCargo()
    {
        return $this->hasOne(Cargo::className(), ['id_cargo' => 'id_cargo']);
    }
}
