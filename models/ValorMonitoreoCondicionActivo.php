<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "valor_monitoreo_condicion_activo".
 *
 * @property int $id_tarea
 * @property int $id_activo
 * @property int $id_monitoreo_condicion
 * @property int $id_sistema_medida
 * @property string $valor_uso_nuevo
 * @property string $valor_uso_limite
 * @property string $valor_interno
 * @property string $valor_central
 * @property string $valor_externo
 * @property string $valor_desgaste
 * @property string $presion_inflado
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo $activo
 * @property MonitoreoCondicion $monitoreoCondicion
 * @property Tarea $tarea 
 */
class ValorMonitoreoCondicionActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'valor_monitoreo_condicion_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'id_activo', 'id_monitoreo_condicion', 'id_sistema_medida', 'valor_uso_nuevo', 'valor_uso_limite', 'valor_interno', 'valor_central', 'valor_externo', 'valor_desgaste', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_tarea', 'id_activo', 'id_monitoreo_condicion', 'id_sistema_medida', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor_uso_nuevo', 'valor_uso_limite', 'valor_interno', 'valor_central', 'valor_externo', 'valor_desgaste', 'presion_inflado'], 'number'],
            [['id_tarea', 'id_activo', 'id_monitoreo_condicion', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_tarea', 'id_activo', 'id_monitoreo_condicion', 'fecha_creacion', 'activate']],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_monitoreo_condicion'], 'exist', 'skipOnError' => true, 'targetClass' => MonitoreoCondicion::className(), 'targetAttribute' => ['id_monitoreo_condicion' => 'id_monitoreo_condicion']],
	        [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']], 
		];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea' => 'Id Tarea',
            'id_activo' => 'Id Activo',
            'id_monitoreo_condicion' => 'Id Monitoreo Condicion',
            'id_sistema_medida' => 'Id Sistema Medida',
            'valor_uso_nuevo' => 'Valor Uso Nuevo',
            'valor_uso_limite' => 'Valor Uso Limite',
            'valor_interno' => 'Valor Interno',
            'valor_central' => 'Valor Central',
            'valor_externo' => 'Valor Externo',
            'valor_desgaste' => 'Valor Desgaste',
            'presion_inflado' => 'Presion Inflado',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
    public function getMonitoreoCondicion()
    {
        return $this->hasOne(MonitoreoCondicion::className(), ['id_monitoreo_condicion' => 'id_monitoreo_condicion']);
    }
	
	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getTarea() 
	{ 
       return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']); 
	} 
}
