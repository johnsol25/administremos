<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_horario".
 *
 * @property int $id_empleado_horario
 * @property int $id_empleado
 * @property int $id_turno
 * @property int $id_subproceso
 * @property string $fecha_inicio
 * @property string $hora_inicio
 * @property string $fecha_fin
 * @property string $hora_fin
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empleado $empleado
 * @property Subproceso $subproceso
 * @property Turno $turno
 * @property EmpleadoHorarioHoras[] $empleadoHorarioHoras
 */
class EmpleadoHorario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_horario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'fecha_inicio', 'hora_inicio', 'fecha_fin', 'hora_fin', 'usuario_id', 'activate'], 'required'],
            [['id_empleado', 'id_turno', 'id_subproceso', 'usuario_id', 'activate'], 'integer'],
            [['fecha_inicio', 'hora_inicio', 'fecha_fin', 'hora_fin', 'fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
            [['id_turno'], 'exist', 'skipOnError' => true, 'targetClass' => Turno::className(), 'targetAttribute' => ['id_turno' => 'id_turno']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado_horario' => 'Id Empleado Horario',
            'id_empleado' => 'Empleado',
            'id_turno' => 'Turno',
            'id_subproceso' => 'Subproceso',
            'fecha_inicio' => 'Fecha Inicio',
            'hora_inicio' => 'Hora Inicio',
            'fecha_fin' => 'Fecha Fin',
            'hora_fin' => 'Hora Fin',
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
    public function getSubproceso()
    {
        return $this->hasOne(Subproceso::className(), ['id_subproceso' => 'id_subproceso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTurno()
    {
        return $this->hasOne(Turno::className(), ['id_turno' => 'id_turno']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoHorarioHoras()
    {
        return $this->hasMany(EmpleadoHorarioHoras::className(), ['id_empleado_horario' => 'id_empleado_horario']);
    }
}
