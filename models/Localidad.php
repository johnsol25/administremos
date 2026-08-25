<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "localidad".
 *
 * @property int $id_localidad
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_ciudad
 *
 * @property Ciudad $ciudad
 * @property ParteMarcaUbicacion[] $parteMarcaUbicacions
 * @property Sucursal[] $sucursals
 */
class Localidad extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'localidad';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'id_ciudad','codigo','nombre','activate','id_ciudad'], 'required'],
            [['usuario_id', 'activate', 'id_ciudad'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_ciudad'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad' => 'id_ciudad']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_localidad' => 'Id Localidad',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_ciudad' => 'Ciudad',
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
    public function getCiudad()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaUbicacions()
    {
        return $this->hasMany(ParteMarcaUbicacion::className(), ['localidad_id' => 'id_localidad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSucursals()
    {
        return $this->hasMany(Sucursal::className(), ['id_localidad' => 'id_localidad']);
    }
}