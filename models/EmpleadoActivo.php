<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_activo".
 *
 * @property int $id_empleado
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property string $actividad 1-RESPONSABLE, 2-CUIDADO, 3-USO
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empleado $empleado
 */
class EmpleadoActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'id_activo', 'codigo', 'actividad', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_empleado', 'id_activo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['actividad'], 'string', 'max' => 1],
            [['id_empleado', 'id_activo', 'codigo', 'actividad', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_empleado', 'id_activo', 'codigo', 'actividad', 'fecha_creacion', 'activate']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado' => 'Id Empleado',
            'id_activo' => 'Id Activo',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'actividad' => '1-RESPONSABLE, 2-CUIDADO, 3-USO',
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
}
