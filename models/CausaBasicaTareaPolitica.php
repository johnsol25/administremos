<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_basica_tarea_politica".
 *
 * @property int $id_causa_basica
 * @property int $id_tarea_politica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property CausaBasica $causaBasica
 * @property TareaPolitica $tareaPolitica
 */
class CausaBasicaTareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_basica_tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_basica', 'id_tarea_politica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_causa_basica', 'id_tarea_politica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_causa_basica', 'id_tarea_politica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_causa_basica', 'id_tarea_politica', 'fecha_creacion', 'activate']],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_basica' => 'Id Causa Basica',
            'id_tarea_politica' => 'Id Tarea Politica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasica()
    {
        return $this->hasOne(CausaBasica::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
