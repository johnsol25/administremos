<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "concepto_transaccion_tipo_transaccion".
 *
 * @property int $id_tipo_transaccion
 * @property int $id_concepto_transaccion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ConceptoTransaccion $conceptoTransaccion
 * @property TipoTransaccion $tipoTransaccion
 */
class ConceptoTransaccionTipoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'concepto_transaccion_tipo_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tipo_transaccion', 'id_concepto_transaccion', 'usuario_id'], 'required'],
            [['id_tipo_transaccion', 'id_concepto_transaccion', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tipo_transaccion', 'id_concepto_transaccion'], 'unique', 'targetAttribute' => ['id_tipo_transaccion', 'id_concepto_transaccion']],
            [['id_concepto_transaccion'], 'exist', 'skipOnError' => true, 'targetClass' => ConceptoTransaccion::className(), 'targetAttribute' => ['id_concepto_transaccion' => 'id_concepto_transaccion']],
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
            'id_concepto_transaccion' => 'Id Concepto Transaccion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getConceptoTransaccion()
    {
        return $this->hasOne(ConceptoTransaccion::className(), ['id_concepto_transaccion' => 'id_concepto_transaccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTransaccion()
    {
        return $this->hasOne(TipoTransaccion::className(), ['id_tipo_transaccion' => 'id_tipo_transaccion']);
    }
}
