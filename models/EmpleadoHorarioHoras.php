<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_horario_horas".
 *
 * @property int $id_empleado_horario_horas
 * @property int $id_empleado_horario
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property EmpleadoHorario $empleadoHorario
 */
class EmpleadoHorarioHoras extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_horario_horas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado_horario', 'hora_inicio', 'hora_fin', 'usuario_id', 'activate'], 'required'],
            [['id_empleado_horario', 'usuario_id', 'activate'], 'integer'],
            [['hora_inicio', 'hora_fin', 'fecha_creacion'], 'safe'],
            [['id_empleado_horario'], 'exist', 'skipOnError' => true, 'targetClass' => EmpleadoHorario::className(), 'targetAttribute' => ['id_empleado_horario' => 'id_empleado_horario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado_horario_horas' => 'Id Empleado Horario Horas',
            'id_empleado_horario' => 'Id Empleado Horario',
            'hora_inicio' => 'Hora Inicio',
            'hora_fin' => 'Hora Fin',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoHorario()
    {
        return $this->hasOne(EmpleadoHorario::className(), ['id_empleado_horario' => 'id_empleado_horario']);
    }
}
