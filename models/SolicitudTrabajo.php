<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "solicitud_trabajo".
 *
 * @property int $id_solicitud_trabajo
 * @property string $codigo
 * @property string $fecha_entrega
 * @property int $equipo_funciona
 * @property string $observacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_solicitud_infomante campo agregado solo en integración infomante
 * @property int $id_area
 *
 * @property HistorialTareaSolicitudTrabajo[] $historialTareaSolicitudTrabajos
 * @property Area $area
 * @property SolicitudTrabajoEstado[] $solicitudTrabajoEstados
 * @property Estado[] $estados
 * @property Tarea[] $tareas
 */
class SolicitudTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'solicitud_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_entrega', 'equipo_funciona', 'usuario_id', 'id_area'], 'required'],
            [['fecha_entrega', 'fecha_creacion'], 'safe'],
            [['equipo_funciona', 'usuario_id', 'activate', 'id_solicitud_infomante', 'id_area'], 'integer'],
            [['observacion'], 'string'],
            [['codigo'], 'string', 'max' => 50],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_solicitud_trabajo' => 'Id Solicitud Trabajo',
            'codigo' => 'Codigo',
            'fecha_entrega' => 'Fecha Entrega',
            'equipo_funciona' => 'Equipo Funciona',
            'observacion' => 'Observacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_solicitud_infomante' => 'campo agregado solo en integración infomante',
            'id_area' => 'Id Area',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudTrabajoEstados()
    {
        return $this->hasMany(SolicitudTrabajoEstado::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstados()
    {
        return $this->hasMany(Estado::className(), ['id_estado' => 'id_estado'])->viaTable('solicitud_trabajo_estado', ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
    }
}
