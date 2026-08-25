<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alerta".
 *
 * @property int $id_alerta
 * @property string $nombre_alerta
 * @property string $tiempo_referencia
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_elemento
 * @property int $id_empresa
 *
 * @property AlertaEmpleado[] $alertaEmpleados
 * @property Empleado[] $empleados
 */
class Alerta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alerta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre_alerta', 'tiempo_referencia', 'usuario_id', 'id_empresa'], 'required'],
            [['descripcion'], 'string'],
            [['usuario_id', 'activate', 'id_elemento', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre_alerta'], 'string', 'max' => 255],
            [['tiempo_referencia'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alerta' => 'Id Alerta',
            'nombre_alerta' => 'Nombre Alerta',
            'tiempo_referencia' => 'Tiempo Referencia',
            'descripcion' => 'Descripcion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_elemento' => 'Id Elemento',
            'id_empresa' => 'Id Empresa',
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
    public function getAlertaEmpleados()
    {
        return $this->hasMany(AlertaEmpleado::className(), ['id_alerta' => 'id_alerta']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('alerta_empleado', ['id_alerta' => 'id_alerta']);
    }
}
