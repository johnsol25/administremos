<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alerta_empleado_calendarizacion".
 *
 * @property int $id_alerta_empleado_calendarizacion
 * @property int $id_alerta
 * @property int $id_empleado
 * @property int $mes
 * @property int $dia_mes
 * @property string $dia 0:domingo;1:lunes;2:martes;3:miercoles;4:jueves;5;viernes;6:sabado
 * @property string $hora
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property AlertaEmpleado $alerta
 */
class AlertaEmpleadoCalendarizacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alerta_empleado_calendarizacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alerta', 'id_empleado', 'usuario_id'], 'required'],
            [['id_alerta', 'id_empleado', 'mes', 'dia_mes', 'usuario_id', 'activate'], 'integer'],
            [['hora', 'fecha_creacion'], 'safe'],
            [['dia'], 'string', 'max' => 25],
            [['id_alerta', 'id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => AlertaEmpleado::className(), 'targetAttribute' => ['id_alerta' => 'id_alerta', 'id_empleado' => 'id_empleado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alerta_empleado_calendarizacion' => 'Id Alerta Empleado Calendarizacion',
            'id_alerta' => 'Id Alerta',
            'id_empleado' => 'Id Empleado',
            'mes' => 'Mes',
            'dia_mes' => 'Dia Mes',
            'dia' => '0:domingo;1:lunes;2:martes;3:miercoles;4:jueves;5;viernes;6:sabado',
            'hora' => 'Hora',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
        return $this->hasOne(AlertaEmpleado::className(), ['id_alerta' => 'id_alerta', 'id_empleado' => 'id_empleado']);
    }
}
