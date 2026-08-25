<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "fuec_conductor".
 *
 * @property int $id_fuec_conductor
 * @property int $id_fuec
 * @property int $id_conductor
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empleado $conductor
 * @property Fuec $fuec
 */
class FuecConductor extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fuec_conductor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_fuec', 'id_conductor', 'usuario_id', 'activate'], 'required'],
            [['id_fuec', 'id_conductor', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_conductor'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_conductor' => 'id_empleado']],
            [['id_fuec'], 'exist', 'skipOnError' => true, 'targetClass' => Fuec::className(), 'targetAttribute' => ['id_fuec' => 'id_fuec']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_fuec_conductor' => 'Id Fuec Conductor',
            'id_fuec' => 'Id Fuec',
            'id_conductor' => 'Id Conductor',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConductor()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_conductor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuec()
    {
        return $this->hasOne(Fuec::className(), ['id_fuec' => 'id_fuec']);
    }
}
