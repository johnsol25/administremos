<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contenido_transaccion_parte".
 *
 * @property int $id_contenido_transaccion_parte
 * @property int $id_detalle_transaccion_parte
 * @property int $id_tipo_transaccion
 * @property int $parte_marca_id
 * @property string $cantidad
 * @property string $cantidad_requerida
 * @property string $cantidad_pendiente
 * @property string $cantidad_solicitada
 * @property string $cantidad_ingresada
 * @property string $lote
 * @property string $fecha_entrega
 * @property string $fecha_entrega_pendiente
 * @property string $fecha_caducidad
 * @property string $fecha_fin_garantia
 * @property string $precio_unitario
 * @property string $descuento
 * @property int $unidad_medida_garantia_id
 * @property int $valor_garantia
 * @property int $ubicacion_procedencia_id
 * @property int $ubicacion_entrega_id
 * @property int $nro_solicitud_compra
 * @property int $nro_orden_compra
 * @property int $id_calidad_parte
 * @property bool $producto_conforme
 * @property int $bodega_id
 * @property int $ubicacion_id
 * @property double $valor_iva 
 * @property string $valor_total_con_iva
 * @property int $activo_id
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_centro_costo
 *
 * @property DetalleTransaccionParte $detalleTransaccionParte
 */
class ContenidoTransaccionParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contenido_transaccion_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_detalle_transaccion_parte', 'id_tipo_transaccion', 'parte_marca_id', 'cantidad', 'usuario_id', 'activate'], 'required'],
            [['id_detalle_transaccion_parte', 'id_tipo_transaccion', 'parte_marca_id', 'unidad_medida_garantia_id', 'valor_garantia', 'ubicacion_procedencia_id', 'ubicacion_entrega_id', 'nro_solicitud_compra', 'nro_orden_compra', 'id_calidad_parte', 'bodega_id', 'ubicacion_id', 'activo_id', 'usuario_id', 'activate', 'id_centro_costo'], 'integer'],
            [['cantidad', 'cantidad_pendiente', 'cantidad_solicitada', 'cantidad_ingresada', 'precio_unitario', 'descuento', 'valor_iva', 'valor_total_con_iva'], 'number'],
            [['fecha_entrega', 'fecha_entrega_pendiente', 'fecha_caducidad', 'fecha_fin_garantia', 'fecha_creacion'], 'safe'],
            [['producto_conforme'], 'boolean'],
            [['lote'], 'string', 'max' => 50],
            [['id_detalle_transaccion_parte', 'id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => DetalleTransaccionParte::className(), 'targetAttribute' => ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte', 'id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contenido_transaccion_parte' => 'Id Contenido Transaccion Parte',
            'id_detalle_transaccion_parte' => 'Id Detalle Transaccion Parte',
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'parte_marca_id' => 'Parte Marca ID',
            'cantidad' => 'Cantidad',
            'cantidad_pendiente' => 'Cantidad Pendiente',
            'cantidad_solicitada' => 'Cantidad Solicitada',
            'cantidad_ingresada' => 'Cantidad Ingresada',
            'lote' => 'Lote',
            'fecha_entrega' => 'Fecha Entrega',
            'fecha_entrega_pendiente' => 'Fecha Entrega Pendiente',
            'fecha_caducidad' => 'Fecha Caducidad',
            'fecha_fin_garantia' => 'Fecha Fin Garantia',
            'precio_unitario' => 'Precio Unitario',
            'descuento' => 'Descuento',
            'unidad_medida_garantia_id' => 'Unidad Medida Garantia ID',
            'valor_garantia' => 'Valor Garantia',
            'ubicacion_procedencia_id' => 'Ubicacion Procedencia ID',
            'ubicacion_entrega_id' => 'Ubicacion Entrega ID',
			'nro_solicitud_compra' => 'Nro Solicitud Compra', 
            'nro_orden_compra' => 'Nro Orden Compra',
            'id_calidad_parte' => 'Id Calidad Parte',
            'producto_conforme' => 'Producto Conforme',
            'bodega_id' => 'Bodega ID',
            'ubicacion_id' => 'Ubicacion ID',
			'valor_iva' => 'Valor Iva', 
            'valor_total_con_iva' => 'Valor Total Con Iva',
            'activo_id' => 'Activo ID',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_centro_costo' => 'Id Centro Costo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccionParte()
    {
        return $this->hasOne(DetalleTransaccionParte::className(), ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte', 'id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
