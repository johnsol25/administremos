<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tiempo".
 *
 * @property int $id_tiempo
 * @property int $dias
 * @property int $horas
 * @property int $minutos
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tarea_politica
 * @property int $id_tarea
 *
 * @property TareaPolitica $tareaPolitica
 * @property Tarea $tarea
 */
class Tiempo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tiempo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['dias', 'horas', 'minutos', 'usuario_id', 'activate', 'id_tarea_politica', 'id_tarea'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_politica', 'id_tarea'], 'required'],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tiempo' => 'Id Tiempo',
            'dias' => 'Dias',
            'horas' => 'Horas',
            'minutos' => 'Minutos',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_tarea' => 'Id Tarea',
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
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
