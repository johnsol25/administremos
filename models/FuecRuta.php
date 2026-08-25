<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "fuec_ruta".
 *
 * @property int $id_fuec_ruta
 * @property int $id_fuec
 * @property int $id_ciudad_origen
 * @property int $id_ciudad_destino
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Ciudad $ciudadDestino
 * @property Fuec $fuec
 * @property Ciudad $ciudadOrigen
 */
class FuecRuta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fuec_ruta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_fuec', 'id_ciudad_origen', 'id_ciudad_destino', 'usuario_id', 'activate'], 'required'],
            [['id_fuec', 'id_ciudad_origen', 'id_ciudad_destino', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_ciudad_destino'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad_destino' => 'id_ciudad']],
            [['id_fuec'], 'exist', 'skipOnError' => true, 'targetClass' => Fuec::className(), 'targetAttribute' => ['id_fuec' => 'id_fuec']],
            [['id_ciudad_origen'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad_origen' => 'id_ciudad']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_fuec_ruta' => 'Id Fuec Ruta',
            'id_fuec' => 'Id Fuec',
            'id_ciudad_origen' => 'Id Ciudad Origen',
            'id_ciudad_destino' => 'Id Ciudad Destino',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudadDestino()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad_destino']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuec()
    {
        return $this->hasOne(Fuec::className(), ['id_fuec' => 'id_fuec']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudadOrigen()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad_origen']);
    }
}
