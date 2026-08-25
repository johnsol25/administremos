<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inspeccion_activo_empleado".
 *
 * @property int $id_inspeccion_activo_empleado
 * @property int $id_inspeccion_activo
 * @property int $id_empleado
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Empleado $empleado
 * @property InspeccionActivo $inspeccionActivo
 * @property Usuario $usuario
 */
class InspeccionActivoEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inspeccion_activo_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_inspeccion_activo', 'id_empleado', 'usuario_id', 'activate'], 'required'],
            [['id_inspeccion_activo', 'id_empleado', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_inspeccion_activo'], 'exist', 'skipOnError' => true, 'targetClass' => InspeccionActivo::className(), 'targetAttribute' => ['id_inspeccion_activo' => 'id_inspeccion_activo']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_inspeccion_activo_empleado' => 'Id Inspeccion Activo Empleado',
            'id_inspeccion_activo' => 'Id Inspeccion Activo',
            'id_empleado' => 'Id Empleado',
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
    public function getInspeccionActivo()
    {
        return $this->hasOne(InspeccionActivo::className(), ['id_inspeccion_activo' => 'id_inspeccion_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::className(), ['id' => 'usuario_id']);
    }
}
