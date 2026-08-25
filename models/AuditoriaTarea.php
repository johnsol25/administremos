<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "auditoria_tarea".
 *
 * @property int $id_auditoria_tarea
 * @property int $id_tarea
 * @property int $id_orden_trabajo
 * @property int $id_resultado
 * @property int $id_epp_seguridad
 * @property int $id_diligenciamiento
 * @property int $id_ejecucion_tarea
 * @property int $id_tiempo_ejecucion
 * @property int $id_torques_conocimiento_tecnico
 * @property int $id_empleado
 * @property string $observacion
 * @property string $proceso 1- planeacion 2-programacion 3-ejecucion 4-cierre
 * @property int $activate
 * @property string $fecha_creacion
 * @property int $usuario_id
 *
 * @property Empleado $empleado
 * @property OrdenTrabajo $ordenTrabajo
 * @property Tarea $tarea
 */
class AuditoriaTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'auditoria_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'id_orden_trabajo', 'id_epp_seguridad', 'id_diligenciamiento', 'id_ejecucion_tarea', 'id_tiempo_ejecucion', 'id_torques_conocimiento_tecnico', 'id_empleado', 'activate', 'usuario_id'], 'integer'],
            [['id_resultado', 'id_epp_seguridad', 'id_diligenciamiento', 'id_ejecucion_tarea', 'id_tiempo_ejecucion', 'id_torques_conocimiento_tecnico', 'id_empleado', 'proceso', 'activate', 'usuario_id'], 'required'],
            [['id_resultado'], 'number'],
            [['observacion'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['proceso'], 'string', 'max' => 15],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_auditoria_tarea' => 'Id Auditoria Tarea',
            'id_tarea' => 'Id Tarea',
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'id_resultado' => '1-correcta, 2-incorrecta',
			'id_epp_seguridad' => 'id_epp_seguridad',
            'id_diligenciamiento' => 'id_diligenciamiento',
            'id_ejecucion_tarea' => 'id_ejecucion_tarea',
            'id_tiempo_ejecucion' => 'id_tiempo_ejecucion',
            'id_torques_conocimiento_tecnico' => 'id_torques_conocimiento_tecnico',
            'id_empleado' => 'Id Empleado',
            'observacion' => 'Observacion',
            'proceso' => '1- planeacion 2-programacion 3-ejecucion 4-cierre',
            'activate' => 'Estado',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario Creador',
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
