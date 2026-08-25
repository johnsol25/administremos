<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_detalle_transaccion_parte".
 *
 * @property int $id_detalle_transaccion_parte
 * @property string $accion APRUEBA, DESAPRUEBA
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_causa_accion
 *
 * @property DetalleTransaccionParte $detalleTransaccionParte
 */
class HistorialDetalleTransaccionParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_detalle_transaccion_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_detalle_transaccion_parte', 'accion', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_detalle_transaccion_parte', 'usuario_id', 'activate', 'id_causa_accion'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['accion'], 'string', 'max' => 10],
            [['id_detalle_transaccion_parte', 'accion', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_detalle_transaccion_parte', 'accion', 'fecha_creacion', 'activate']],
            [['id_detalle_transaccion_parte'], 'exist', 'skipOnError' => true, 'targetClass' => DetalleTransaccionParte::className(), 'targetAttribute' => ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_detalle_transaccion_parte' => 'Id Detalle Transaccion Parte',
            'accion' => 'APRUEBA, DESAPRUEBA',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_causa_accion' => 'Id Causa Accion',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDetalleTransaccionParte()
    {
        return $this->hasOne(DetalleTransaccionParte::className(), ['id_detalle_transaccion_parte' => 'id_detalle_transaccion_parte']);
    }
}
