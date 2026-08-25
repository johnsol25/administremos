<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "valor_variable_activo_pre".
 *
 * @property int $id_valor_variable_activo_pre
 * @property string $valor_variable
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property string $fecha_lectura
 * @property int $activate
 * @property int $id_activo
 * @property int $id_variable_control
 * @property int $fuente_actualizacion 
 *
 * @property Activo $activo
 * @property VariableControl $variableControl
 */
class ValorVariableActivoPre extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'valor_variable_activo_pre';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['valor_variable', 'usuario_id', 'id_activo', 'id_variable_control','fecha_lectura','fuente_actualizacion'], 'required'],
            [['valor_variable'], 'number'],
            [['usuario_id', 'activate'], 'integer'],
            [['id_activo', 'id_variable_control'], 'string'],
            [['fecha_creacion', 'fecha_lectura'], 'safe'],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_variable_control'], 'exist', 'skipOnError' => true, 'targetClass' => VariableControl::className(), 'targetAttribute' => ['id_variable_control' => 'id_variable_control']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_valor_variable_activo_pre' => 'Id Valor Variable Activo Pre',
            'valor_variable' => 'Valor Variable',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Actualización',
            'fecha_lectura' => 'Fecha Lectura',
            'activate' => 'Estado',
            'id_activo' => 'Activo',
            'id_variable_control' => 'Variable Control',
			'fuente_actualizacion' => 'Fuente Actualización'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVariableControl()
    {
        return $this->hasOne(VariableControl::className(), ['id_variable_control' => 'id_variable_control']);
    }
}
