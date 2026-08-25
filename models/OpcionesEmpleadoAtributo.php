<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "opciones_empleado_atributo".
 *
 * @property int $id_opciones_atributo_empleado
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empleado_atributo
 *
 * @property EmpleadoAtributo $empleadoAtributo
 */
class OpcionesEmpleadoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'opciones_empleado_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_empleado_atributo'], 'required'],
            [['usuario_id', 'activate', 'id_empleado_atributo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_empleado_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => EmpleadoAtributo::className(), 'targetAttribute' => ['id_empleado_atributo' => 'id_empleado_atributo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_opciones_atributo_empleado' => 'Id Opciones Atributo Empleado',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empleado_atributo' => 'Id Empleado Atributo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoAtributo()
    {
        return $this->hasOne(EmpleadoAtributo::className(), ['id_empleado_atributo' => 'id_empleado_atributo']);
    }
}
