<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "estado_documento_tipo_transaccion".
 *
 * @property int $id_tipo_transaccion
 * @property int $id_estado_documento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TipoTransaccion $tipoTransaccion
 */
class EstadoDocumentoTipoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estado_documento_tipo_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tipo_transaccion', 'id_estado_documento', 'usuario_id', 'activate'], 'required'],
            [['id_tipo_transaccion', 'id_estado_documento', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tipo_transaccion', 'id_estado_documento', 'activate'], 'unique', 'targetAttribute' => ['id_tipo_transaccion', 'id_estado_documento', 'activate']],
            [['id_tipo_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoTransaccion::className(), 'targetAttribute' => ['id_tipo_transaccion' => 'id_tipo_transaccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_transaccion' => 'Id Tipo Transaccion',
            'id_estado_documento' => 'Id Estado Documento',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTransaccion()
    {
        return $this->hasOne(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
