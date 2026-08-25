<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "detalle_transaccion_parte".
 *
 * @property int $id_detalle_transaccion_parte
 * @property string $codigo_doc
 * @property string $consecutivo_alterno
 * @property int $id_tipo_transaccion
 * @property int $motivo_id
 * @property string $fecha_transaccion
 * @property int $orden_trabajo_id
 * @property int $prioridad_id
 * @property string $fecha_requerido
 * @property int $activo_id
 * @property int $proveedor_id
 * @property string $responsable_id
 * @property int $detalle_transaccion_parte_padre_id
 * @property string $observacion_transaccion
 * @property string $empresa_transportadora
 * @property string $placa_vehiculo_transporta
 * @property string $num_interno_vehiculo_transporta
 * @property string $conductor_transportador
 * @property int $usuario_recibe_id
 * @property int $usuario_revisa_aprueba_id
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_aprobador_id
 * @property int $id_estado_documento_transaccion
 * @property int $usuario_aprobador_documento_id
 * @property string $fecha_aprobacion_documento
 *
 * @property ContenidoTransaccionParte[] $contenidoTransaccionPartes
 * @property DetalleTransaccionLogCreacion[] $detalleTransaccionLogCreacions
 * @property ConceptoTransaccion $motivo
 * @property TipoTransaccion $tipoTransaccion
 * @property HistorialDetalleTransaccionParte[] $historialDetalleTransaccionPartes
 */
class DetalleTransaccionParte extends \yii\db\ActiveRecord
{
	/**
	* {@inheritdoc}
	*/
    public static function tableName()
    {
        return 'detalle_transaccion_parte';
    }

	/**
	 * {@inheritdoc}
	 */
	public function rules()
    {
        return [
            [['id_tipo_transaccion', 'motivo_id', 'id_estado_documento_transaccion', 'usuario_id', 'activate'], 'required'],
            [['id_tipo_transaccion', 'motivo_id', 'orden_trabajo_id', 'prioridad_id', 'activo_id', 'proveedor_id', 'detalle_transaccion_parte_padre_id', 'id_estado_documento_transaccion', 'usuario_recibe_id', 'usuario_revisa_aprueba_id', 'usuario_id', 'activate', 'usuario_aprobador_id', 'usuario_aprobador_documento_id'], 'integer'],
            [['fecha_transaccion', 'fecha_requerido', 'fecha_creacion', 'orden_trabajo_id', 'fecha_aprobacion_documento'], 'safe'],
            [['observacion_transaccion'], 'string'],
            [['codigo_doc', 'consecutivo_alterno', 'responsable_id', 'placa_vehiculo_transporta'], 'string', 'max' => 50],
            [['empresa_transportadora', 'conductor_transportador'], 'string', 'max' => 255],
            [['num_interno_vehiculo_transporta'], 'string', 'max' => 20],
            [['motivo_id'], 'exist', 'skipOnError' => true, 'targetClass' => ConceptoTransaccion::className(), 'targetAttribute' => ['motivo_id' => 'id_concepto_transaccion']],
            [['id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoTransaccion::className(), 'targetAttribute' => ['id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

	/**
	* {@inheritdoc}
	*/
    public function attributeLabels()
    {
        return [
            'id_detalle_transaccion_parte' => 'Id Detalle Transaccion Parte',
            'codigo_doc' => 'Codigo Doc',
            'consecutivo_alterno' => 'Consecutivo Alterno',
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'motivo_id' => 'Motivo ID',
            'fecha_transaccion' => 'Fecha Transaccion',
            'orden_trabajo_id' => 'Nro Orden Trabajo',
            'prioridad_id' => 'Prioridad ID',
            'fecha_requerido' => 'Fecha Requerido',
            'activo_id' => 'Activo ID',
            'proveedor_id' => 'Proveedor ID',
            'responsable_id' => 'Responsable ID',
            'detalle_transaccion_parte_padre_id' => 'Detalle Transaccion Parte Padre ID',
            'observacion_transaccion' => 'Observacion Transaccion',
            'empresa_transportadora' => 'Empresa Transportadora',
            'placa_vehiculo_transporta' => 'Placa Vehiculo Transporta',
            'num_interno_vehiculo_transporta' => 'Num Interno Vehiculo Transporta',
            'conductor_transportador' => 'Conductor Transportador',
            'usuario_recibe_id' => 'Usuario Recibe ID',
            'usuario_revisa_aprueba_id' => 'Usuario Revisa Aprueba ID',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'usuario_aprobador_id' => 'Usuario Aprobador ID',
            'id_estado_documento_transaccion' => 'Estado Documento Transaccion',
            'usuario_aprobador_documento_id' => 'Usuario Aprobador Documento',
            'fecha_aprobacion_documento' => 'Fecha Aprobacion Documento',
        ];
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
    public function getContenidoTransaccionPartes()
    {
        return $this->hasMany(ContenidoTransaccionParte::className(), ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte', 'id_tipo_transaccion' => 'id_tipo_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccionLogCreacions()
    {
        return $this->hasMany(DetalleTransaccionLogCreacion::className(), ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte']);
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getMotivo()
	{
		return $this->hasOne(ConceptoTransaccion::className(), ['id_concepto_transaccion' => 'motivo_id']);
	}

	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getTipoTransaccion() 
	{ 
		return $this->hasOne(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']); 
	} 

	/** 
	* @return \yii\db\ActiveQuery 
	*/ 
	public function getHistorialDetalleTransaccionPartes() 
	{ 
		return $this->hasMany(HistorialDetalleTransaccionParte::className(), ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte']); 
	} 
}