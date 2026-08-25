<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sintoma_tarea_politica".
 *
 * @property int $id_tarea_politica
 * @property int $id_sintoma
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property Sintoma $sintoma
 * @property TareaPolitica $tareaPolitica
 */
class SintomaTareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sintoma_tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_politica', 'id_sintoma', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_tarea_politica', 'id_sintoma', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_politica', 'id_sintoma', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_tarea_politica', 'id_sintoma', 'fecha_creacion', 'activate']],
            [['id_sintoma'], 'exist', 'skipOnError' => true, 'targetClass' => Sintoma::className(), 'targetAttribute' => ['id_sintoma' => 'id_sintoma']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_sintoma' => 'Id Sintoma',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintoma()
    {
        return $this->hasOne(Sintoma::className(), ['id_sintoma' => 'id_sintoma']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
