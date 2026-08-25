<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contrato_ruta".
 *
 * @property int $id_contrato_ruta
 * @property int $id_contrato
 * @property int $id_ciudad_origen
 * @property int $id_ciudad_destino
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Contrato $contrato
 * @property Ciudad $ciudadDestino
 * @property Ciudad $ciudadOrigen
 */
class ContratoRuta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contrato_ruta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_contrato', 'id_ciudad_origen', 'id_ciudad_destino', 'usuario_id', 'activate'], 'required'],
            [['id_contrato', 'id_ciudad_origen', 'id_ciudad_destino', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_contrato'], 'exist', 'skipOnError' => true, 'targetClass' => Contrato::className(), 'targetAttribute' => ['id_contrato' => 'id_contrato']],
            [['id_ciudad_destino'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad_destino' => 'id_ciudad']],
            [['id_ciudad_origen'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad_origen' => 'id_ciudad']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contrato_ruta' => 'Id Contrato Ruta',
            'id_contrato' => 'Id Contrato',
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
    public function getContrato()
    {
        return $this->hasOne(Contrato::className(), ['id_contrato' => 'id_contrato']);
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
    public function getCiudadOrigen()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad_origen']);
    }
}
