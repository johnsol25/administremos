<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "arbol".
 *
 * @property int $id_arbol
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property EstructuraArbol[] $estructuraArbols
 */
class Arbol extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'arbol';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'usuario_id', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_arbol' => 'Id Arbol',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
    public function getEstructuraArbols()
    {
        return $this->hasMany(EstructuraArbol::className(), ['id_arbol' => 'id_arbol']);
    }
}
