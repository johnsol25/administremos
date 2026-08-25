<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_empleado_atributo".
 *
 * @property int $id_empleado_atributo
 * @property string $valor
 * @property int $creador 1-sistema 2-usuario
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empleado
 *
 * @property EmpleadoAtributo $empleadoAtributo
 * @property Empleado $empleado
 */
class EmpleadoEmpleadoAtributo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_empleado_atributo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_empleado_atributo', 'usuario_id', 'id_empleado'], 'required'],
            [['id_empleado_atributo', 'creador', 'usuario_id', 'activate', 'id_empleado'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor'], 'string', 'max' => 20],
            [['id_empleado_atributo', 'id_empleado'], 'unique', 'targetAttribute' => ['id_empleado_atributo', 'id_empleado']],
            [['id_empleado_atributo'], 'exist', 'skipOnError' => true, 'targetClass' => EmpleadoAtributo::className(), 'targetAttribute' => ['id_empleado_atributo' => 'id_empleado_atributo']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado_atributo' => 'Id Empleado Atributo',
            'valor' => 'Valor',
            'creador' => '1-sistema
2-usuario',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empleado' => 'Id Empleado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoAtributo()
    {
        return $this->hasOne(EmpleadoAtributo::className(), ['id_empleado_atributo' => 'id_empleado_atributo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }
}
