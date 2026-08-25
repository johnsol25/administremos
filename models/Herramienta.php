<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "herramienta".
 *
 * @property int $id_herramienta
 * @property string $id_parte 
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Parte $parte 
 * @property HerramientaMetrologica[] $herramientaMetrologicas
 * @property HerramientaTareaTeorica[] $herramientaTareaTeoricas
 */
class Herramienta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'herramienta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_parte', 'usuario_id', 'activate'], 'integer'],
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
            'id_herramienta' => 'Id Herramienta',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_parte' => 'Parte',
        ];
    }

	/** 
    * @return \yii\db\ActiveQuery 
    */ 
    public function getParte() 
    { 
       return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']); 
    }
	
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramientaMetrologicas()
    {
        return $this->hasMany(HerramientaMetrologica::className(), ['id_herramienta' => 'id_herramienta']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramientaTareaTeoricas()
    {
        return $this->hasMany(HerramientaTareaTeorica::className(), ['id_herramienta' => 'id_herramienta']);
    }
}
