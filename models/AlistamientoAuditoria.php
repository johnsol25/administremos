<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alistamiento_auditoria".
 *
 * @property int $id_alistamiento_auditoria
 * @property string $auditoria
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $nro_revision
 */
class AlistamientoAuditoria extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alistamiento_auditoria';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['auditoria', 'usuario_id', 'activate', 'nro_revision'], 'required'],
            [['auditoria'], 'string'],
            [['usuario_id', 'activate', 'nro_revision'], 'integer'],
            [['fecha_creacion'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alistamiento_auditoria' => 'Id Alistamiento Auditoria',
            'auditoria' => 'Auditoria',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'nro_revision' => 'Nro Revision',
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
}
