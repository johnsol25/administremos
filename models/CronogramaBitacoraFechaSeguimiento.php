<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cronograma_bitacora_fecha_seguimiento".
 *
 * @property int $id_cronograma_bitacora_fecha_seguimiento
 * @property int $id_cronograma_bitacora
 * @property string $fecha_seguimiento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property CronogramaBitacora $cronogramaBitacora
 * @property CronogramaBitacoraSeguimiento[] $cronogramaBitacoraSeguimientos
 */
class CronogramaBitacoraFechaSeguimiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cronograma_bitacora_fecha_seguimiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cronograma_bitacora', 'usuario_id', 'activate'], 'required'],
            [['id_cronograma_bitacora', 'usuario_id', 'activate'], 'integer'],
            [['fecha_seguimiento', 'fecha_creacion'], 'safe'],
            [['id_cronograma_bitacora'], 'exist', 'skipOnError' => true, 'targetClass' => CronogramaBitacora::className(), 'targetAttribute' => ['id_cronograma_bitacora' => 'id_cronograma_bitacora']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cronograma_bitacora_fecha_seguimiento' => 'Id Cronograma Bitacora Fecha Seguimiento',
            'id_cronograma_bitacora' => 'Id Cronograma Bitacora',
            'fecha_seguimiento' => 'Fecha Seguimiento',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacora()
    {
        return $this->hasOne(CronogramaBitacora::className(), ['id_cronograma_bitacora' => 'id_cronograma_bitacora']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoraSeguimientos()
    {
        return $this->hasMany(CronogramaBitacoraSeguimiento::className(), ['id_cronograma_bitacora_fecha_seguimiento' => 'id_cronograma_bitacora_fecha_seguimiento']);
    }
}
