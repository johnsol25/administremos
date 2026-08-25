<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "variable_control_activo".
 *
 * @property int $id_variable_control
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property string $valor_variable
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $num_variable
 * @property int $ied_estimado_diario
 * @property double $valor_max_diario
 * @property double $delta_valor_variable_control
 *
 * @property Activo $activo
 * @property VariableControl $variableControl
 */
class VariableControlActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'variable_control_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_variable_control', 'id_activo', 'valor_variable', 'usuario_id', 'fecha_creacion', 'activate', 'num_variable', 'ied_estimado_diario', 'valor_max_diario'], 'required'],
            [['id_variable_control', 'id_activo', 'usuario_id', 'activate', 'num_variable', 'ied_estimado_diario'], 'integer'],
            [['valor_variable', 'valor_max_diario','delta_valor_variable_control'], 'number'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['id_variable_control', 'id_activo', 'valor_variable', 'fecha_creacion', 'activate', 'num_variable'], 'unique', 'targetAttribute' => ['id_variable_control', 'id_activo', 'valor_variable', 'fecha_creacion', 'activate', 'num_variable']],
            [['id_activo', 'codigo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo' => 'codigo']],
            [['id_variable_control'], 'exist', 'skipOnError' => true, 'targetClass' => VariableControl::className(), 'targetAttribute' => ['id_variable_control' => 'id_variable_control']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_variable_control' => 'Id Variable Control',
            'id_activo' => 'Id Activo',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'valor_variable' => 'Valor Variable',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'num_variable' => 'Num Variable',
            'ied_estimado_diario' => 'Ied Estimado Diario',
            'valor_max_diario' => 'Valor Máximo Diario',
            'delta_valor_variable_control' => 'Delta Valor Variable Control',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVariableControl()
    {
        return $this->hasOne(VariableControl::className(), ['id_variable_control' => 'id_variable_control']);
    }
}
