<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_cierre_pnc".
 *
 * @property int $id_soporte_cierre_pnc
 * @property int $id_cierre_pnc
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property CierrePnc $cierrePnc
 */
class SoporteCierrePnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_cierre_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cierre_pnc', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_cierre_pnc', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_cierre_pnc'], 'exist', 'skipOnError' => true, 'targetClass' => CierrePnc::className(), 'targetAttribute' => ['id_cierre_pnc' => 'id_cierre_pnc']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_cierre_pnc' => 'Id Soporte Cierre Pnc',
            'id_cierre_pnc' => 'Id Cierre Pnc',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCierrePnc()
    {
        return $this->hasOne(CierrePnc::className(), ['id_cierre_pnc' => 'id_cierre_pnc']);
    }
}
