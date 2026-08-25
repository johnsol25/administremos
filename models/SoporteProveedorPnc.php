<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_proveedor_pnc".
 *
 * @property int $id_soporte_proveedor_pnc
 * @property int $id_proveedor_pnc
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ProveedorPnc $proveedorPnc
 */
class SoporteProveedorPnc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_proveedor_pnc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_proveedor_pnc', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_proveedor_pnc', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_proveedor_pnc'], 'exist', 'skipOnError' => true, 'targetClass' => ProveedorPnc::className(), 'targetAttribute' => ['id_proveedor_pnc' => 'id_proveedor_pnc']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_proveedor_pnc' => 'Id Soporte Proveedor Pnc',
            'id_proveedor_pnc' => 'Id Proveedor Pnc',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProveedorPnc()
    {
        return $this->hasOne(ProveedorPnc::className(), ['id_proveedor_pnc' => 'id_proveedor_pnc']);
    }
}
