<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_parada_tarea_tarea".
 *
 * @property int $id_causa_parada_tarea
 * @property int $id_tarea_ejecucion
 * @property int $id_empleado
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property CausaParadaTarea $causaParadaTarea
 * @property Empleado $empleado
 * @property TareaEjecucion $tareaEjecucion
 */
class CausaParadaTareaTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_parada_tarea_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_parada_tarea', 'id_tarea_ejecucion', 'id_empleado', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_causa_parada_tarea', 'id_tarea_ejecucion', 'id_empleado', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_causa_parada_tarea', 'id_tarea_ejecucion', 'id_empleado', 'fecha_creacion'], 'unique', 'targetAttribute' => ['id_causa_parada_tarea', 'id_tarea_ejecucion', 'id_empleado', 'fecha_creacion']],
            [['id_causa_parada_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => CausaParadaTarea::className(), 'targetAttribute' => ['id_causa_parada_tarea' => 'id_causa_parada_tarea']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_tarea_ejecucion'], 'exist', 'skipOnError' => true, 'targetClass' => TareaEjecucion::className(), 'targetAttribute' => ['id_tarea_ejecucion' => 'id_tarea_ejecucion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_parada_tarea' => 'Id Causa Parada Tarea',
            'id_tarea_ejecucion' => 'Id Tarea Ejecucion',
            'id_empleado' => 'Id Empleado',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaParadaTarea()
    {
        return $this->hasOne(CausaParadaTarea::className(), ['id_causa_parada_tarea' => 'id_causa_parada_tarea']);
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
    public function getTareaEjecucion()
    {
        return $this->hasOne(TareaEjecucion::className(), ['id_tarea_ejecucion' => 'id_tarea_ejecucion']);
    }
}
