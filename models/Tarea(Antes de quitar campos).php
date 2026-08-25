<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea".
 *
 * @property int $id_tarea
 * @property string $observacion
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property int $usuario_id
 * @property string $incremento_diario
 * @property string $fecha_propuesta
 * @property string $fecha_ultimo_manto
 * @property string $fecha_proximo_manto
 * @property int $urgente
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_zona_maquina
 * @property int $id_responsable
 * @property int $id_oficio
 * @property int $id_sintoma
 * @property int $id_prioridad
 * @property int $id_causa_basica
 * @property int $id_solicitud_trabajo
 * @property int $id_orden_trabajo
 * @property int $id_plan_trabajo
 * @property int $id_tarea_politica
 * @property int $id_activo
 *
 * @property CausaBasica $causaBasica
 * @property Oficio $oficio
 * @property OrdenTrabajo $ordenTrabajo
 * @property PlanTrabajo $planTrabajo
 * @property Prioridad $prioridad
 * @property Responsable $responsable
 * @property Sintoma $sintoma
 * @property SolicitudTrabajo $solicitudTrabajo
 * @property TareaPolitica $tareaPolitica
 * @property ZonaMaquina $zonaMaquina
 * @property TareaEmpleado[] $tareaEmpleados
 * @property TareaEstado[] $tareaEstados
 * @property Estado[] $estados
 * @property Tiempo[] $tiempos
 */
class Tarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['observacion'], 'string'],
            [['fecha_inicio', 'fecha_fin', 'fecha_propuesta', 'fecha_ultimo_manto', 'fecha_proximo_manto', 'fecha_creacion', 'modo_deteccion'], 'safe'],
            [['usuario_id', 'id_zona_maquina', 'id_responsable', 'id_oficio', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_tarea_politica', 'id_activo'], 'required'],
            [['usuario_id', 'urgente', 'activate', 'id_zona_maquina', 'id_responsable', 'id_oficio', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_solicitud_trabajo', 'id_orden_trabajo', 'id_plan_trabajo', 'id_tarea_politica', 'id_activo'], 'integer'],
            [['incremento_diario'], 'number'],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
            [['id_oficio'], 'exist', 'skipOnError' => true, 'targetClass' => Oficio::className(), 'targetAttribute' => ['id_oficio' => 'id_oficio']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
            [['id_plan_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => PlanTrabajo::className(), 'targetAttribute' => ['id_plan_trabajo' => 'id_plan_trabajo']],
            [['id_prioridad'], 'exist', 'skipOnError' => true, 'targetClass' => Prioridad::className(), 'targetAttribute' => ['id_prioridad' => 'id_prioridad']],
            [['id_responsable'], 'exist', 'skipOnError' => true, 'targetClass' => Responsable::className(), 'targetAttribute' => ['id_responsable' => 'id_responsable']],
            [['id_sintoma'], 'exist', 'skipOnError' => true, 'targetClass' => Sintoma::className(), 'targetAttribute' => ['id_sintoma' => 'id_sintoma']],
            [['id_solicitud_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => SolicitudTrabajo::className(), 'targetAttribute' => ['id_solicitud_trabajo' => 'id_solicitud_trabajo']],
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
            'id_tarea' => 'Id Tarea',
            'observacion' => 'Observacion',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'usuario_id' => 'Usuario ID',
            'incremento_diario' => 'Incremento Diario',
            'fecha_propuesta' => 'Fecha_propuesta',
            'fecha_ultimo_manto' => 'Fecha Ultimo Manto',
            'fecha_proximo_manto' => 'Fecha Proximo Manto',
            'urgente' => 'Urgente',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_zona_maquina' => 'Id Zona Maquina',
            'id_responsable' => 'Id Responsable',
            'id_oficio' => 'Id Oficio',
            'id_sintoma' => 'Id Sintoma',
            'id_prioridad' => 'Id Prioridad',
            'id_causa_basica' => 'Id Causa Basica',
            'id_solicitud_trabajo' => 'Id Solicitud Trabajo',
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'id_plan_trabajo' => 'Id Plan Trabajo',
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_activo' => 'Id Activo',
            'modo_deteccion' => 'modo detección',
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
    public function getOficio()
    {
        return $this->hasOne(Oficio::className(), ['id_oficio' => 'id_oficio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajo()
    {
        return $this->hasOne(PlanTrabajo::className(), ['id_plan_trabajo' => 'id_plan_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPrioridad()
    {
        return $this->hasOne(Prioridad::className(), ['id_prioridad' => 'id_prioridad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsable()
    {
        return $this->hasOne(Responsable::className(), ['id_responsable' => 'id_responsable']);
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
    public function getSolicitudTrabajo()
    {
        return $this->hasOne(SolicitudTrabajo::className(), ['id_solicitud_trabajo' => 'id_solicitud_trabajo']);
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaEmpleados()
    {
        return $this->hasMany(TareaEmpleado::className(), ['id_tarea' => 'id_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaEstados()
    {
        return $this->hasMany(TareaEstado::className(), ['id_tarea' => 'id_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstados()
    {
        return $this->hasMany(Estado::className(), ['id_estado' => 'id_estado'])->viaTable('tarea_estado', ['id_tarea' => 'id_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTiempos()
    {
        return $this->hasMany(Tiempo::className(), ['id_tarea' => 'id_tarea']);
    }
}
