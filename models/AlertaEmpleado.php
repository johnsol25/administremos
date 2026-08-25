<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alerta_empleado".
 *
 * @property int $id_alerta
 * @property int $id_empleado
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_id
 *
 * @property Alerta $alerta
 * @property Empleado $empleado
 * @property AlertaEmpleadoCalendarizacion[] $alertaEmpleadoCalendarizacions
 */
class AlertaEmpleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alerta_empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alerta', 'id_empleado', 'usuario_id'], 'required'],
            [['id_alerta', 'id_empleado', 'activate', 'usuario_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_alerta', 'id_empleado'], 'unique', 'targetAttribute' => ['id_alerta', 'id_empleado']],
            [['id_alerta'], 'exist', 'skipOnError' => true, 'targetClass' => Alerta::className(), 'targetAttribute' => ['id_alerta' => 'id_alerta']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alerta' => 'Id Alerta',
            'id_empleado' => 'Id Empleado',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'usuario_id' => 'Usuario ID',
        ];
    }

	public function beforeSave($argumento=null)
	{
		// Tipo letra configuracion sistema
		if(Yii::$app->params['tipo_letra'] == 'none'){
		}
		if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			$this->attributes = array_map('strtoupper',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			$this->attributes = array_map('strtolower',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			$this->attributes = array_map('ucwords',$this->attributes);
		}

		return true;
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlerta()
    {
        return $this->hasOne(Alerta::className(), ['id_alerta' => 'id_alerta']);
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
    public function getAlertaEmpleadoCalendarizacions()
    {
        return $this->hasMany(AlertaEmpleadoCalendarizacion::className(), ['id_alerta' => 'id_alerta', 'id_empleado' => 'id_empleado']);
    }
}
