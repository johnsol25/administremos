<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orden_trabajo_empleado".
 *
 * @property int $id_orden_trabajo_empleado
 * @property int $id_orden_trabajo
 * @property string $tiempo_planeacion
 * @property string $tiempo_programacion
 * @property string $tiempo_ejecucion
 * @property string $tiempo_cierre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $proceso 1- solicitud 2-planeacion 3-programacion 4- ejecucion 5-cierre
 * @property int $aprobado
 * @property int $id_empleado
 *
 * @property Empleado $empleado
 * @property OrdenTrabajo $ordenTrabajo
 */
class OrdenTrabajoEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orden_trabajo_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_orden_trabajo', 'usuario_id', 'activate', 'tiempo_planeacion', 'tiempo_programacion', 'tiempo_ejecucion', 'tiempo_cierre', 'proceso', 'aprobado', 'id_empleado'], 'required'],
            [['id_orden_trabajo', 'usuario_id', 'activate', 'aprobado', 'id_empleado'], 'integer'],
            [['tiempo_planeacion', 'tiempo_programacion', 'tiempo_ejecucion', 'tiempo_cierre'], 'number'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_orden_trabajo_empleado' => 'Id Orden Trabajo Empleado',
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'proceso' => 'Proceso',
            'aprobado' => 'Aprobado',
            'id_empleado' => 'Id Empleado',
            'tiempo_planeacion' => 'Tiempo Planeación',          
            'tiempo_programacion' => 'Tiempo Programación',          
            'tiempo_ejecucion' => 'Tiempo Ejecución',
            'tiempo_cierre' => 'Tiempo Cierre',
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
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }
}
