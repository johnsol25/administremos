<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "plan_trabajo_tarea_tarea_teorica".
 *
 * @property int $id_plan_trabajo_tarea_tarea_teorica
 * @property int $id_plan_trabajo_tarea
 * @property int $id_tarea_teorica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property PlanTrabajoTarea $planTrabajoTarea
 * @property TareaTeorica $tareaTeorica
 */
class PlanTrabajoTareaTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plan_trabajo_tarea_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_plan_trabajo_tarea', 'id_tarea_teorica', 'usuario_id', 'activate'], 'required'],
            [['id_plan_trabajo_tarea', 'id_tarea_teorica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_plan_trabajo_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => PlanTrabajoTarea::className(), 'targetAttribute' => ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_plan_trabajo_tarea_tarea_teorica' => 'Id Plan Trabajo Tarea Tarea Teorica',
            'id_plan_trabajo_tarea' => 'Id Plan Trabajo Tarea',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajoTarea()
    {
        return $this->hasOne(PlanTrabajoTarea::className(), ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
