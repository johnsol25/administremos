<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_oficio".
 *
 * @property int $id_empleado
 * @property int $id_oficio
 * @property int $activate
 *
 * @property Empleado $empleado
 * @property Oficio $oficio
 */
class EmpleadoOficio extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_oficio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'id_oficio', 'activate'], 'required'],
            [['id_empleado', 'id_oficio', 'activate'], 'integer'],
            [['id_empleado', 'id_oficio'], 'unique', 'targetAttribute' => ['id_empleado', 'id_oficio']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_oficio'], 'exist', 'skipOnError' => true, 'targetClass' => Oficio::className(), 'targetAttribute' => ['id_oficio' => 'id_oficio']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado' => 'Id Empleado',
            'id_oficio' => 'Id Oficio',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOficio()
    {
        return $this->hasOne(Oficio::className(), ['id_oficio' => 'id_oficio']);
    }
}
