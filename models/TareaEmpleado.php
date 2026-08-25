<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_empleado".
 *
 * @property int $id_tarea_empleado
 * @property string $tiempo_planeacion
 * @property string $tiempo_programacion 
 * @property string $tiempo_ejecucion
 * @property string $tiempo_cierre
 * @property int $activate
 * @property string $proceso
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $id_tarea
 * @property int $id_empleado
 * @property int $aprobado
 *
 * @property Empleado $empleado
 * @property Tarea $tarea
 */
class TareaEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'id_empleado', 'tiempo_planeacion', 'tiempo_programacion', 'tiempo_ejecucion', 'tiempo_cierre', 'usuario_id', 'aprobado', 'proceso'], 'required'],
            [['tiempo_planeacion', 'tiempo_programacion', 'tiempo_ejecucion', 'tiempo_cierre'], 'number'],
            [['activate', 'usuario_id', 'id_tarea', 'id_empleado', 'aprobado'], 'integer'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_empleado' => 'Id Tarea Empleado',
            'tiempo_planeacion' => 'Tiempo Planeación',
            'tiempo_programacion' => 'Tiempo Programación',
            'tiempo_ejecucion' => 'Tiempo Ejecución',            
            'tiempo_cierre' => 'Tiempo Cierre',            
            'activate' => 'Estado',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id' => 'Usuario Creador',
            'id_tarea' => 'Id Tarea',
            'id_empleado' => 'Id Empleado',
            'aprobado' => 'Aprobado',
			'proceso' => 'Proceso',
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
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
