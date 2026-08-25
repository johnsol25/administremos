<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "zona_maquina_tarea_politica".
 *
 * @property int $id_zona_maquina
 * @property int $id_tarea_politica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property TareaPolitica $tareaPolitica
 * @property ZonaMaquina $zonaMaquina
 */
class ZonaMaquinaTareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'zona_maquina_tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_zona_maquina', 'id_tarea_politica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_zona_maquina', 'id_tarea_politica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_zona_maquina', 'id_tarea_politica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_zona_maquina', 'id_tarea_politica', 'fecha_creacion', 'activate']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
            [['id_zona_maquina'], 'exist', 'skipOnError' => true, 'targetClass' => ZonaMaquina::className(), 'targetAttribute' => ['id_zona_maquina' => 'id_zona_maquina']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_zona_maquina' => 'Id Zona Maquina',
            'id_tarea_politica' => 'Id Tarea Politica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getZonaMaquina()
    {
        return $this->hasOne(ZonaMaquina::className(), ['id_zona_maquina' => 'id_zona_maquina']);
    }
}
