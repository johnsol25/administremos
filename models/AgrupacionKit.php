<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agrupacion_kit".
 *
 * @property int $id_agrupacion_kit
 * @property string $codigo
 * @property string $nombre
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ParteAgrupacionKit[] $parteAgrupacionKits
 * @property Parte[] $partes
 */
class AgrupacionKit extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agrupacion_kit';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'id_empresa', 'usuario_id', 'activate'], 'required'],
            [['id_empresa', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_agrupacion_kit' => 'Id Agrupacion Kit',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario Creación',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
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
    public function getParteAgrupacionKits()
    {
        return $this->hasMany(ParteAgrupacionKit::className(), ['id_agrupacion_kit' => 'id_agrupacion_kit']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['id_parte' => 'id_parte'])->viaTable('parte_agrupacion_kit', ['id_agrupacion_kit' => 'id_agrupacion_kit']);
    }
}
