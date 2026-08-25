<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cronograma_bitacora_seguimiento".
 *
 * @property int $id_cronograma_bitacora_seguimiento
 * @property int $id_cronograma_bitacora
 * @property int $id_cronograma_bitacora_fecha_seguimiento
 * @property string $observacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property double $porcentaje_avance
 *
 * @property CronogramaBitacoraFechaSeguimiento $cronogramaBitacoraFechaSeguimiento
 * @property CronogramaBitacora $cronogramaBitacora
 */
class CronogramaBitacoraSeguimiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cronograma_bitacora_seguimiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cronograma_bitacora', 'observacion', 'usuario_id', 'activate'], 'required'],
            [['id_cronograma_bitacora', 'id_cronograma_bitacora_fecha_seguimiento', 'usuario_id', 'activate'], 'integer'],
            [['observacion'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['porcentaje_avance'], 'number'],
            [['id_cronograma_bitacora_fecha_seguimiento'], 'exist', 'skipOnError' => true, 'targetClass' => CronogramaBitacoraFechaSeguimiento::className(), 'targetAttribute' => ['id_cronograma_bitacora_fecha_seguimiento' => 'id_cronograma_bitacora_fecha_seguimiento']],
            [['id_cronograma_bitacora'], 'exist', 'skipOnError' => true, 'targetClass' => CronogramaBitacora::className(), 'targetAttribute' => ['id_cronograma_bitacora' => 'id_cronograma_bitacora']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cronograma_bitacora_seguimiento' => 'Id Cronograma Bitacora Seguimiento',
            'id_cronograma_bitacora' => 'Id Cronograma Bitacora',
            'id_cronograma_bitacora_fecha_seguimiento' => 'Id Cronograma Bitacora Fecha Seguimiento',
            'observacion' => 'Observacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'porcentaje_avance' => 'Porcentaje Avance',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoraFechaSeguimiento()
    {
        return $this->hasOne(CronogramaBitacoraFechaSeguimiento::className(), ['id_cronograma_bitacora_fecha_seguimiento' => 'id_cronograma_bitacora_fecha_seguimiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacora()
    {
        return $this->hasOne(CronogramaBitacora::className(), ['id_cronograma_bitacora' => 'id_cronograma_bitacora']);
    }
}
