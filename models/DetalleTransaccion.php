<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "detalle_transaccion".
 *
 * @property int $id_detalle_transaccion
 * @property string $codigo_doc
 * @property int $ubicacion_origen_id
 * @property int $ubicacion_destino_id
 * @property int $bodega_origen_id
 * @property int $bodega_destino_id
 * @property string $responsable_id
 * @property string $fecha_transaccion
 * @property string $fecha_solicitud
 * @property int $ubicacion_id
 * @property string $fecha_requerido
 * @property int $usuario_recibe_id
 * @property int $usuario_revisa_aprueba_id
 * @property int $empleado_entrega_id
 * @property string $observacion_transaccion
 * @property int $empresa_transportadora_id
 * @property string $vehiculo_id
 * @property string $conductor_id
 * @property int $proveedor_id
 * @property int $detalle_transaccion_padre_id
 * @property int $id_tipo_transaccion
 * @property int $nro_factura
 * @property int $id_estado_control_activos
 * @property string $condicion_operacion
 * @property string $fecha_probable_entrega
 * @property int $activate
 *
 * @property ContenidoTransaccion[] $contenidoTransaccions
 * @property TipoTransaccion $tipoTransaccion
 */
class DetalleTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'detalle_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ubicacion_origen_id', 'ubicacion_destino_id', 'bodega_origen_id', 'bodega_destino_id', 'ubicacion_id', 'usuario_recibe_id', 'usuario_revisa_aprueba_id', 'empleado_entrega_id', 'empresa_transportadora_id', 'proveedor_id', 'detalle_transaccion_padre_id', 'id_tipo_transaccion', 'nro_factura', 'id_estado_control_activos', 'activate'], 'integer'],
            [['fecha_transaccion', 'fecha_solicitud', 'fecha_requerido', 'observacion_transaccion', 'fecha_probable_entrega'], 'safe'],
            [['observacion_transaccion'], 'string'],
            [['id_tipo_transaccion'], 'required'],
            [['codigo_doc', 'responsable_id', 'vehiculo_id'], 'string', 'max' => 50],
            [['conductor_id'], 'string', 'max' => 255],
            [['condicion_operacion'], 'string', 'max' => 100],
            [['id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoTransaccion::className(), 'targetAttribute' => ['id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_detalle_transaccion' => 'Id Detalle Transaccion',
            'codigo_doc' => 'Codigo Doc',
            'ubicacion_origen_id' => 'Ubicacion Origen ID',
            'ubicacion_destino_id' => 'Ubicacion Destino ID',
            'bodega_origen_id' => 'Bodega Origen ID',
            'bodega_destino_id' => 'Bodega Destino ID',
            'responsable_id' => 'Responsable ID',
            'fecha_transaccion' => 'Fecha Transaccion',
            'fecha_solicitud' => 'Fecha Solicitud',
            'ubicacion_id' => 'Ubicacion ID',
            'fecha_requerido' => 'Fecha Requerido',
            'usuario_recibe_id' => 'Usuario Recibe ID',
            'usuario_revisa_aprueba_id' => 'Empleado Revisa Aprueba ID',
            'empleado_entrega_id' => 'Empleado Entrega ID',
            'observacion_transaccion' => 'Observacion Transaccion',
            'empresa_transportadora_id' => 'Empresa Transportadora ID',
            'vehiculo_id' => 'Vehiculo ID',
            'conductor_id' => 'Conductor ID',
            'proveedor_id' => 'Proveedor ID',
            'detalle_transaccion_padre_id' => 'Detalle Transaccion Padre ID',
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'nro_factura' => 'Nro Factura',
			'id_estado_control_activos' => 'ID Estado Control Activos',
            'condicion_operacion' => 'Condicion Operacion',
            'fecha_probable_entrega' => 'Fecha Probable Entrega',
			'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContenidoTransaccions()
    {
        return $this->hasMany(ContenidoTransaccion::className(), ['id_detalle_transaccion' => 'id_detalle_transaccion', 'id_tipo_transaccion' => 'id_tipo_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTransaccion()
    {
        return $this->hasOne(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
