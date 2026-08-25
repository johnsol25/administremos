<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_envio_garantia_pnc".
 *
 * @property int $id_soporte_envio_garantia_pnc
 * @property int $id_envio_garantia_pnc
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property EnvioGarantiaPnc $envioGarantiaPnc
 */
class SoporteEnvioGarantiaPnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_envio_garantia_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_envio_garantia_pnc', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_envio_garantia_pnc', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_envio_garantia_pnc'], 'exist', 'skipOnError' => true, 'targetClass' => EnvioGarantiaPnc::className(), 'targetAttribute' => ['id_envio_garantia_pnc' => 'id_envio_garantia_pnc']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_envio_garantia_pnc' => 'Id Soporte Envio Garantia Pnc',
            'id_envio_garantia_pnc' => 'Id Envio Garantia Pnc',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEnvioGarantiaPnc()
    {
        return $this->hasOne(EnvioGarantiaPnc::className(), ['id_envio_garantia_pnc' => 'id_envio_garantia_pnc']);
    }
}
