<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_restriccion".
 *
 * @property int $id_empleado
 * @property int $id_restriccion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empleado $empleado
 * @property Restriccion $restriccion
 */
class EmpleadoRestriccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_restriccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'id_restriccion', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_empleado', 'id_restriccion', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado', 'id_restriccion', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_empleado', 'id_restriccion', 'fecha_creacion', 'activate']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_restriccion'], 'exist', 'skipOnError' => true, 'targetClass' => Restriccion::className(), 'targetAttribute' => ['id_restriccion' => 'id_restriccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado' => 'Id Empleado',
            'id_restriccion' => 'Id Restriccion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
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
    public function getRestriccion()
    {
        return $this->hasOne(Restriccion::className(), ['id_restriccion' => 'id_restriccion']);
    }
}
