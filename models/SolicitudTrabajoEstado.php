<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "solicitud_trabajo_estado".
 *
 * @property int $id_solicitud_trabajo
 * @property int $id_estado
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_id
 * @property Estado $estado
 * @property SolicitudTrabajo $solicitudTrabajo
 */
class SolicitudTrabajoEstado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'solicitud_trabajo_estado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_solicitud_trabajo', 'id_estado', 'fecha_creacion', 'usuario_id'], 'required'],
            [['id_solicitud_trabajo', 'id_estado', 'activate', 'usuario_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_solicitud_trabajo', 'id_estado', 'fecha_creacion'], 'unique', 'targetAttribute' => ['id_solicitud_trabajo', 'id_estado', 'fecha_creacion']],
            [['id_estado'], 'exist', 'skipOnError' => true, 'targetClass' => Estado::className(), 'targetAttribute' => ['id_estado' => 'id_estado']],
            [['id_solicitud_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => SolicitudTrabajo::className(), 'targetAttribute' => ['id_solicitud_trabajo' => 'id_solicitud_trabajo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_solicitud_trabajo' => 'Id Solicitud Trabajo',
            'id_estado' => 'Id Estado',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'usuario_id' => 'Usuario ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstado()
    {
        return $this->hasOne(Estado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajo()
    {
        return $this->hasOne(SolicitudTrabajo::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
    }
}
