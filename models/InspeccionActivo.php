<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inspeccion_activo".
 *
 * @property int $id_inspeccion_activo
 * @property string $fecha_inspeccion
 * @property int $nro_inspeccion
 * @property int $id_activo_padre
 * @property int $id_activo
 * @property string $valor_externo
 * @property string $valor_central
 * @property string $valor_interno
 * @property string $valor_encontrado
 * @property int $id_variable_control
 * @property string $valor_variable_control_actual
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Alistamiento[] $alistamientos
 * @property Activo $activoPadre 
 * @property Activo $activo
 * @property VariableControl $variableControl
 * @property InspeccionActivoEmpleado[] $inspeccionActivoEmpleados
 */
class InspeccionActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inspeccion_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_inspeccion', 'fecha_creacion'], 'safe'],
            [['fecha_inspeccion', 'id_activo_padre', 'id_activo', 'id_variable_control', 'valor_variable_control_actual', 'usuario_id', 'activate'], 'required'],
            [['nro_inspeccion', 'id_activo_padre', 'id_activo', 'id_variable_control', 'usuario_id', 'activate'], 'integer'],
            [['valor_externo', 'valor_central', 'valor_interno', 'valor_encontrado', 'valor_variable_control_actual'], 'number'],
			[['id_activo_padre'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo_padre' => 'id_activo']], 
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
            'id_inspeccion_activo' => 'Id Inspeccion Activo',
            'fecha_inspeccion' => 'Fecha Inspección',
            'nro_inspeccion' => 'Nro Inspección',
            'id_activo_padre' => 'Activo',
            'id_activo' => 'Activo hijo',
            'valor_externo' => 'Profundidad Exterior',
            'valor_central' => 'Profundidad Centro',
            'valor_interno' => 'Profundidad Interior',
            'valor_encontrado' => 'Presión Encontrada',
            'id_variable_control' => 'Variable Control',
            'valor_variable_control_actual' => 'Valor Actual Var. Ctrl',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getAlistamientos()
	{
		return $this->hasMany(Alistamiento::className(), ['id_inspeccion_activo' => 'id_inspeccion_activo']);
	}

	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getActivoPadre() 
	{ 
		return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo_padre']); 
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
	
	/**
    * @return \yii\db\ActiveQuery
    */
	public function getInspeccionActivoEmpleados()
	{
		return $this->hasMany(InspeccionActivoEmpleado::className(), ['id_inspeccion_activo' => 'id_inspeccion_activo']);
	}
}
