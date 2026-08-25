<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contenido_transaccion".
 *
 * @property int $id_contenido_transaccion
 * @property int $tarea_id
 * @property int $activo_id
 * @property int $parte_id
 * @property string $consecutivo_almacen
 * @property string $consecutivo_CGUNO
 * @property int $orden_trabajo_id
 * @property string $proveedor_id
 * @property int $cantidad_id
 * @property int $motivo_id
 * @property string $valor
 * @property string $iva
 * @property string $rte_fuente
 * @property string $rte_ica
 * @property string $descuento
 * @property int $precio_unitario
 * @property string $fecha_caducidad
 * @property int $ubicacion_procedencia_id
 * @property bool $producto_confiable
 * @property string $marcado_fisico_parte
 * @property int $id_detalle_transaccion
 * @property int $id_tipo_transaccion
 * @property int $id_zona_maquina
 * @property int $id_calidad_repuesto
 * @property int $alistamiento_id
 * @property int $marca_remanofactura
 * @property int $activate
 *
 * @property DetalleTransaccion $detalleTransaccion
 */
class ContenidoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contenido_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tarea_id', 'activo_id', 'parte_id', 'orden_trabajo_id', 'cantidad_id', 'motivo_id', 'precio_unitario', 'ubicacion_procedencia_id', 'id_detalle_transaccion', 'id_tipo_transaccion', 'id_zona_maquina', 'id_calidad_repuesto', 'alistamiento_id', 'marca_remanofactura', 'activate'], 'integer'],
            [['valor', 'iva', 'rte_fuente', 'rte_ica', 'descuento'], 'number'],
            [['fecha_caducidad'], 'safe'],
            [['producto_confiable'], 'boolean'],
            [['id_detalle_transaccion', 'id_tipo_transaccion'], 'required'],
            [['consecutivo_almacen', 'consecutivo_CGUNO', 'proveedor_id', 'marcado_fisico_parte'], 'string', 'max' => 50],
            [['id_detalle_transaccion', 'id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => DetalleTransaccion::className(), 'targetAttribute' => ['id_detalle_transaccion' => 'id_detalle_transaccion', 'id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contenido_transaccion' => 'Id Contenido Transaccion',
            'tarea_id' => 'Tarea ID',
            'activo_id' => 'Activo ID',
            'parte_id' => 'Parte ID',
            'consecutivo_almacen' => 'Consecutivo Almacen',
            'consecutivo_CGUNO' => 'Consecutivo  Cguno',
            'orden_trabajo_id' => 'Orden Trabajo ID',
            'proveedor_id' => 'Proveedor ID',
            'cantidad_id' => 'Cantidad ID',
            'motivo_id' => 'Motivo ID',
            'valor' => 'Valor',
            'iva' => 'Iva',
            'rte_fuente' => 'Rte Fuente',
            'rte_ica' => 'Rte Ica',
            'descuento' => 'Descuento',
            'precio_unitario' => 'Precio Unitario',
            'fecha_caducidad' => 'Fecha Caducidad',
            'ubicacion_procedencia_id' => 'Ubicacion Procedencia ID',
            'producto_confiable' => 'Producto Confiable',
            'marcado_fisico_parte' => 'Marcado Fisico Parte',
            'id_detalle_transaccion' => 'Id Detalle Transaccion',
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'id_zona_maquina' => 'Zona Maquina',
            'id_calidad_repuesto' => 'Calidad Repuesto',
            'alistamiento_id' => 'Nro Novedad',
            'marca_remanofactura' => 'Marca Remanofactura',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccion()
    {
        return $this->hasOne(DetalleTransaccion::className(), ['id_detalle_transaccion' => 'id_detalle_transaccion', 'id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
