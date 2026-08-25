<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_politica_monitoreo_condicion".
 *
 * @property int $id_monitoreo_condicion
 * @property int $id_tarea_politica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property MonitoreoCondicion $monitoreoCondicion
 * @property TareaPolitica $tareaPolitica
 */
class TareaPoliticaMonitoreoCondicion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_politica_monitoreo_condicion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_monitoreo_condicion', 'id_tarea_politica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_monitoreo_condicion', 'id_tarea_politica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_monitoreo_condicion', 'id_tarea_politica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_monitoreo_condicion', 'id_tarea_politica', 'fecha_creacion', 'activate']],
            [['id_monitoreo_condicion'], 'exist', 'skipOnError' => true, 'targetClass' => MonitoreoCondicion::className(), 'targetAttribute' => ['id_monitoreo_condicion' => 'id_monitoreo_condicion']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_monitoreo_condicion' => 'Id Monitoreo Condicion',
            'id_tarea_politica' => 'Id Tarea Politica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMonitoreoCondicion()
    {
        return $this->hasOne(MonitoreoCondicion::className(), ['id_monitoreo_condicion' => 'id_monitoreo_condicion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
