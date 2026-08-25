<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_padrino_empleado".
 *
 * @property int $id_historial_padrino_empleado
 * @property int $id_empleado
 * @property int $id_padrino
 * @property int $usuario_id
 * @property int $activate
 * @property string $fecha_creacion
 * @property string $fecha_inactivacion
 *
 * @property Empleado $empleado
 * @property Empleado $padrino
 */
class HistorialPadrinoEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_padrino_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado', 'id_padrino', 'usuario_id', 'activate'], 'required'],
            [['id_empleado', 'id_padrino', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion', 'fecha_inactivacion'], 'safe'],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_padrino'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_padrino' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_historial_padrino_empleado' => 'Id Historial Padrino Empleado',
            'id_empleado' => 'Id Empleado',
            'id_padrino' => 'Id Padrino',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'fecha_creacion' => 'Fecha Creacion',
            'fecha_inactivacion' => 'Fecha Inactivacion',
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
    public function getPadrino()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_padrino']);
    }
}
