<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento".
 *
 * @property int $id_documento
 * @property string $nombre
 * @property string $descripcion
 * @property string $titulo
 * @property string $fecha_vencimiento
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property int $tipo Tipo de documento: 1-licencia transito
 * @property string $kilometraje
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property int $id_empleado
 * @property int $id_accidentes_incidentes
 * @property int $id_orden
 * @property int $id_tarea
 * @property int $id_registro_consulta
 * @property int $id_manto_externo
 * @property int $id_proveedor
 * @property int $id_documento_proveedor
 * @property string $fecha_seguimiento
 * @property int $id_parte
 * @property int $id_alistamiento
 * @property int $id_tarea_teorica
 * @property int $id_tarea_politica
 * @property int $id_plan_trabajo_tarea
 * @property int $id_clase_documento
 * @property int $id_prueba
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property Activo $activo
 * @property Empleado $empleado
 * @property MantoExterno $mantoExterno
 * @property ClaseDocumento $claseDocumento
 * @property OrdenTrabajo $orden
 * @property Parte $parte
 * @property PlanTrabajoTarea $planTrabajoTarea
 * @property Prueba $prueba 
 * @property Tarea $tarea
 */
class Documento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'usuario_id'], 'required'],
            [['descripcion'], 'string'],
            [['fecha_vencimiento', 'fecha_inicio', 'fecha_fin', 'fecha_creacion', 'fecha_seguimiento'], 'safe'],
            [['tipo', 'kilometraje', 'usuario_id', 'activate', 'id_activo', 'id_empleado', 'id_accidentes_incidentes', 'id_orden', 'id_tarea', 'id_registro_consulta', 'id_manto_externo', 'id_proveedor', 'id_documento_proveedor', 'id_parte', 'id_alistamiento', 'id_tarea_teorica', 'id_tarea_politica', 'id_plan_trabajo_tarea', 'id_clase_documento', 'id_prueba'], 'integer'],
            [['nombre', 'titulo'], 'string', 'max' => 255],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_activo', 'codigo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo' => 'codigo']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_manto_externo'], 'exist', 'skipOnError' => true, 'targetClass' => MantoExterno::className(), 'targetAttribute' => ['id_manto_externo' => 'id_manto_externo']],
            [['id_orden'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden' => 'id_orden_trabajo']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_plan_trabajo_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => PlanTrabajoTarea::className(), 'targetAttribute' => ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']],
            [['id_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => Prueba::className(), 'targetAttribute' => ['id_prueba' => 'id_prueba']], 
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_documento' => 'Id Documento',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'titulo' => 'Titulo',
            'fecha_vencimiento' => 'Fecha Vencimiento',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'tipo' => 'Tipo de documento: 1-licencia transito',
            'kilometraje' => 'Kilometraje',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_activo' => 'Id Activo',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'id_empleado' => 'Id Empleado',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'id_orden' => 'Id Orden',
            'id_tarea' => 'Id Tarea',
            'id_registro_consulta' => 'Id Registro Consulta',
            'id_manto_externo' => 'Id Manto Externo',
            'id_proveedor' => 'Id Proveedor',
            'id_documento_proveedor' => 'Id Documento Proveedor',
            'fecha_seguimiento' => 'Fecha Seguimiento',
            'id_parte' => 'Id Parte',
            'id_alistamiento' => 'Id Alistamiento',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_plan_trabajo_tarea' => 'Id Plan Trabajo Tarea',
			'id_clase_documento' => 'Id Clase Documento', 
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMantoExterno()
    {
        return $this->hasOne(MantoExterno::className(), ['id_manto_externo' => 'id_manto_externo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrden()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajoTarea()
    {
        return $this->hasOne(PlanTrabajoTarea::className(), ['id_plan_trabajo_tarea' => 'id_plan_trabajo_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }

	/**
    * @return \yii\db\ActiveQuery
    */
	public function getClaseDocumento()
	{
       return $this->hasOne(ClaseDocumento::className(), ['id_clase_documento' => 'id_clase_documento']);
	}
}
