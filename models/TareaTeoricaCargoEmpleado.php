<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_teorica_cargo_empleado".
 *
 * @property int $id_tarea_teorica_empleado
 * @property int $id_tarea_teorica
 * @property int $id_empleado
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property Empleado $empleado
 * @property TareaTeoricaCargo $tareaTeorica
 */
class TareaTeoricaCargoEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_teorica_cargo_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_teorica', 'id_empleado', 'usuario_id', 'activate'], 'required'],
            [['id_tarea_teorica', 'id_empleado', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeoricaCargo::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_teorica_empleado' => 'Id Tarea Teorica Empleado',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'id_empleado' => 'Id Empleado',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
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
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeoricaCargo::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
