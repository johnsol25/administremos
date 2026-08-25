<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_politica_frecuencia".
 *
 * @property int $id_frecuencia
 * @property int $id_tarea_politica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_frecuencia_min
 * @property int $id_frecuencia_max
 * @property int $id_frecuencia_esp Frecuencia esperada 
 *
 * @property Frecuencia $frecuencia
 * @property FrecuenciaEsperada $frecuenciaEsperada
 * @property TareaPolitica $tareaPolitica
 */
class TareaPoliticaFrecuencia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_politica_frecuencia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_frecuencia', 'id_tarea_politica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_frecuencia', 'id_tarea_politica', 'usuario_id', 'activate', 'id_frecuencia_min', 'id_frecuencia_max', 'id_frecuencia_esp'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_frecuencia', 'id_tarea_politica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_frecuencia', 'id_tarea_politica', 'fecha_creacion', 'activate']],
            [['id_frecuencia'], 'exist', 'skipOnError' => true, 'targetClass' => Frecuencia::className(), 'targetAttribute' => ['id_frecuencia' => 'id_frecuencia']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_frecuencia' => 'Id Frecuencia',
            'id_tarea_politica' => 'Id Tarea Politica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'id_frecuencia_min' => 'Frecuencia Min',
            'id_frecuencia_max' => 'Frecuencia Max',
			'id_frecuencia_esp' => 'Frecuencia esperada', 
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrecuencia()
    {
        return $this->hasOne(Frecuencia::className(), ['id_frecuencia' => 'id_frecuencia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrecuenciaEsperada()
    {
        return $this->hasOne(Frecuencia::className(), ['id_frecuencia' => 'id_frecuencia_esp']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
