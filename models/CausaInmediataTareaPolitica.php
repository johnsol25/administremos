<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_inmediata_tarea_politica".
 *
 * @property int $id_causa_inmediata
 * @property int $id_tarea_politica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property CausaInmediata $causaInmediata
 * @property TareaPolitica $tareaPolitica
 */
class CausaInmediataTareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_inmediata_tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_inmediata', 'id_tarea_politica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_causa_inmediata', 'id_tarea_politica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_causa_inmediata', 'id_tarea_politica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_causa_inmediata', 'id_tarea_politica', 'fecha_creacion', 'activate']],
            [['id_causa_inmediata'], 'exist', 'skipOnError' => true, 'targetClass' => CausaInmediata::className(), 'targetAttribute' => ['id_causa_inmediata' => 'id_causa_inmediata']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_inmediata' => 'Id Causa Inmediata',
            'id_tarea_politica' => 'Id Tarea Politica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediata()
    {
        return $this->hasOne(CausaInmediata::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
