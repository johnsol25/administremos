<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "activo_area".
 *
 * @property int $id_activo
 * @property string $codigo
 * @property int $id_area
 * @property int $activate
 * @property string $fecha_creacion
 * @property int $usuario_id
 *
 * @property Activo $activo
 * @property Area $area
 */
class ActivoArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'activo_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_activo', 'codigo', 'id_area', 'activate', 'usuario_id'], 'required'],
            [['id_activo', 'id_area', 'activate', 'usuario_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['id_activo', 'codigo', 'id_area', 'activate', 'fecha_creacion'], 'unique', 'targetAttribute' => ['id_activo', 'codigo', 'id_area', 'activate', 'fecha_creacion']],
            [['id_activo', 'codigo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo' => 'codigo']],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_activo' => 'Id Activo',
            'codigo' => 'Codigo',
            'id_area' => 'Id Area',
            'activate' => 'Activate',
            'fecha_creacion' => 'Fecha Creacion',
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
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }
}
