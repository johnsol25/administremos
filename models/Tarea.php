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
 * @property string $fecha_propuesta
 * @property int $urgente
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_zona_maquina
 * @property int $id_oficio
 * @property int $id_sintoma
 * @property int $modo_deteccion
 * @property int $id_prioridad
 * @property int $id_causa_basica
 * @property int $id_causa_inmediata  
 * @property int $id_solicitud_trabajo
 * @property int $id_orden_trabajo
 * @property int $id_plan_trabajo
 * @property int $id_tarea_politica
 * @property int $id_politica
 * @property int $id_activo
 * @property int $id_variable_control
 * @property string $valor_var_actual
 * @property string $valor_var_propuesto
 * @property string $tiempo_desplazamiento
 * @property string $tiempo_paro
 * @property string $duracion_parte
 * @property int $id_tarea_asociada
 * @property int $tar_npos_infomante
 *
 * @property Activo $activo
 * @property CausaBasica $causaBasica
 * @property CausaInmediata $causaInmediata
 * @property Oficio $oficio
 * @property Politica $politica
 * @property OrdenTrabajo $ordenTrabajo
 * @property PlanTrabajo $planTrabajo
 * @property Prioridad $prioridad
 * @property Sintoma $sintoma
 * @property SolicitudTrabajo $solicitudTrabajo
 * @property Tarea $tareaAsociada
 * @property TareaPolitica $tareaPolitica
 * @property Subproceso $subproceso
 * @property ZonaMaquina $zonaMaquina
 * @property TareaEmpleado[] $tareaEmpleados

 * @property TareaParteMarca[] $tareaParteMarca
 * @property TareaHerramienta[] $tareaHerramienta

 * @property TareaEstado[] $tareaEstados
 * @property Estado[] $estados
 * @property Tiempo[] $tiempos
 * @property Empleado $responsable
 * @property VariableControl $variableControl
 * @property ModoDeteccion $modoDeteccion
 * @property Sintoma $sintoma
 * @property CausaBasica $causaBasica
 * @property CausaInmediata $causaInmediata
 * @property ZonaMaquina $zonaMaquina
 * @property TipoInventario $tipoInventario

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
            [['fecha_inicio', 'fecha_fin', 'fecha_propuesta', 'fecha_creacion', 'modo_deteccion', 'tiempo_desplazamiento', 'tiempo_paro'], 'safe'],
            [['usuario_id', 'id_zona_maquina', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_tarea_politica', 'id_politica', 'id_activo', 'id_subproceso'], 'required'],
            [['usuario_id', 'urgente', 'activate', 'id_zona_maquina', 'id_sintoma', 'id_prioridad', 'id_causa_basica', 'id_causa_inmediata', 'id_solicitud_trabajo', 'id_orden_trabajo', 'id_plan_trabajo', 'id_tarea_politica', 'id_activo', 'id_variable_control', 'id_tarea_asociada',], 'integer'],
            [['valor_var_actual'], 'number'],
			[['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
			[['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
	        [['id_causa_inmediata'], 'exist', 'skipOnError' => true, 'targetClass' => CausaInmediata::className(), 'targetAttribute' => ['id_causa_inmediata' => 'id_causa_inmediata']], 
			[['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
            [['id_plan_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => PlanTrabajo::className(), 'targetAttribute' => ['id_plan_trabajo' => 'id_plan_trabajo']],
			[['id_prioridad'], 'exist', 'skipOnError' => true, 'targetClass' => Prioridad::className(), 'targetAttribute' => ['id_prioridad' => 'id_prioridad']],
			[['id_responsable'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_responsable' => 'id_empleado']],
            [['id_sintoma'], 'exist', 'skipOnError' => true, 'targetClass' => Sintoma::className(), 'targetAttribute' => ['id_sintoma' => 'id_sintoma']],
            [['id_solicitud_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => SolicitudTrabajo::className(), 'targetAttribute' => ['id_solicitud_trabajo' => 'id_solicitud_trabajo']],
            [['id_tarea_asociada'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea_asociada' => 'id_tarea']],
			[['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
			[['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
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
            'fecha_propuesta' => 'Fecha Propuesta',
            'urgente' => 'Urgente',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_zona_maquina' => 'Id Zona Maquina',
            'id_sintoma' => 'Id Sintoma',
            'id_prioridad' => 'Id Prioridad',
            'id_causa_basica' => 'Id Causa Basica',
			'id_causa_inmediata' => 'Id Causa Inmediata',
            'id_solicitud_trabajo' => 'Id Solicitud Trabajo',
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'id_plan_trabajo' => 'Id Plan Trabajo',
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_politica' => 'Id Politica',
            'id_activo' => 'Id Activo',
			'id_variable_control' => 'Variable Control',
            'modo_deteccion' => 'modo detección',
			'id_subproceso' => 'Id Subproceso',
			'valor_var_actual' => 'Valor variable cierre',
			'valor_var_propuesto' => 'Valor variable propuesto',
			'id_responsable' => 'Id Responsable',
            'tiempo_desplazamiento' => 'T. Desplazamiento',
            'tiempo_paro' => 'Tiempo Paro',
            'id_tarea_asociada' => 'Id Tarea Asociada',
			'tar_npos_infomante' => 'Tar npos Infomante',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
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
	public function getCausaInmediata() 
    { 
       return $this->hasOne(CausaInmediata::className(), ['id_causa_inmediata' => 'id_causa_inmediata']); 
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
    public function getTareaAsociada()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea_asociada']);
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
    public function getPolitica()
    {
        return $this->hasOne(Politica::className(), ['id_politica' => 'id_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */	public function getSubproceso()
	{
		return $this->hasOne(Subproceso::className(), ['id_subproceso' => 'id_subproceso']);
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
    public function getTareaParteMarca()
    {
        return $this->hasMany(TareaParteMarca::className(), ['id_tarea' => 'id_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaHerramienta()
    {
        return $this->hasMany(TareaHerramienta::className(), ['id_tarea' => 'id_tarea']);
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

	/**
    * @return \yii\db\ActiveQuery
    */
	public function getResponsable() 
	{ 
		return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_responsable']); 
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVariableControl()
    {
        return $this->hasMany(VariableControl::className(), ['id_variable_control' => 'id_variable_control']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModoDeteccion()
    {
        return $this->hasOne(ModoDeteccion::className(), ['id_modo_deteccion' => 'modo_deteccion']);
    }	

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoInventario()
    {
        return $this->hasOne(TipoInventario::className(), ['id_tipo_inventario' => 'id_tipo_inventario']);
    }	
		
}
