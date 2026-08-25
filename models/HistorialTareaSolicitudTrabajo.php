<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_tarea_solicitud_trabajo".
 *
 * @property int $id_solicitud_trabajo
 * @property int $id_tarea
 * @property string $accion INCLUYE, DESCARTA
 * @property int $id_causa_parada_tarea
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property SolicitudTrabajo $solicitudTrabajo
 * @property Tarea $tarea
 */
class HistorialTareaSolicitudTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_tarea_solicitud_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_solicitud_trabajo', 'id_tarea', 'accion', 'usuario_id', 'activate'], 'required'],
            [['id_solicitud_trabajo', 'id_tarea', 'id_causa_parada_tarea', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['accion'], 'string', 'max' => 10],
            [['id_solicitud_trabajo', 'id_tarea', 'accion', 'activate','fecha_creacion'], 'unique', 'targetAttribute' => ['id_solicitud_trabajo', 'id_tarea', 'accion', 'activate','fecha_creacion']],
            [['id_solicitud_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => SolicitudTrabajo::className(), 'targetAttribute' => ['id_solicitud_trabajo' => 'id_solicitud_trabajo']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_solicitud_trabajo' => 'Id Solicitud Trabajo',
            'id_tarea' => 'Id Tarea',
            'accion' => 'Accion',
            'id_causa_parada_tarea' => 'id_causa_parada_tarea',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajo()
    {
        return $this->hasOne(SolicitudTrabajo::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
