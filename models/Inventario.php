<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inventario".
 *
 * @property int $id_inventario
 * @property string $fecha_transaccion
 * @property int $consecutivo_alterno
 * @property int $id_parte_marca
 * @property int $id_bodega
 * @property int $id_ubicacion
 * @property string $iva
 * @property string $cantidad_inventario
 * @property string $precio_con_iva
 * @property string $costo_promedio
 * @property string $fecha_caducidad
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ParteMarca $parteMarca
 */
class Inventario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inventario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_transaccion', 'id_parte_marca', 'id_bodega', 'iva', 'cantidad_inventario', 'precio_con_iva', 'costo_promedio','usuario_id', 'activate'], 'required'],
            [['fecha_transaccion', 'fecha_caducidad', 'fecha_creacion'], 'safe'],
            [['consecutivo_alterno', 'id_parte_marca', 'id_bodega', 'id_ubicacion', 'usuario_id', 'activate'], 'integer'],
            [['iva', 'cantidad_inventario', 'precio_con_iva', 'costo_promedio'], 'number'],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_inventario' => 'Id Inventario',
            'fecha_transaccion' => 'Fecha Transaccion',
            'consecutivo_alterno' => 'Consecutivo Alterno',
            'id_parte_marca' => 'Id Parte Marca',
            'id_bodega' => 'Id Bodega',
            'id_ubicacion' => 'Id Ubicacion',
            'iva' => 'Iva',
            'cantidad_inventario' => 'Cantidad Inventario',
            'precio_con_iva' => 'Precio Con Iva',
            'costo_promedio' => 'Costo Promedio',
            'fecha_caducidad' => 'Fecha Caducidad',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }
}
