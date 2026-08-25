<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_teorica".
 *
 * @property int $id_tarea_teorica
 * @property string $codigo
 * @property string $complemento
 * @property int $ejecuciones
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accion
 * @property int $id_ejecucion
 * @property int $id_tipo_tarea
 * @property int $actividad
 * @property int $id_parte
 * @property int $id_clasificacion
 * @property string $tiempo_ejecucion
 * @property string $tiempo_desplazamiento
 * @property string $nodo_padre
 * @property int $id_complemento
 * @property string $agrupacion_tarea
 * @property int $id_tipo_seguridad_componente
 * @property int $tipo_cumplimiento
 *
 * @property HerramientaTareaTeorica[] $herramientaTareaTeoricas
 * @property ParteTareaTeorica[] $parteTareaTeoricas
 * @property Parte[] $partes
 * @property TipoSeguridadComponente $tipoSeguridadComponente 
 * @property PlanTrabajoTareaTareaTeorica[] $planTrabajoTareaTareaTeoricas
 * @property ResponsabilidadAutoridadTareaTeorica[] $responsabilidadAutoridadTareaTeoricas
 * @property TareaPolitica[] $tareaPoliticas
 * @property Accion $accion
 * @property Clasificacion $clasificacion
 * @property Complemento $complemento0
 * @property Ejecucion $ejecucion
 * @property Parte $parte
 * @property TipoTarea $tipoTarea
 * @property TareaTeoricaNivelAdmin[] $tareaTeoricaNivelAdmins
 * @property TareaTeoricaCargo[] $tareaTeoricaCargos
 */
class TareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ejecuciones', 'usuario_id', 'activate', 'id_accion', 'id_ejecucion', 'id_tipo_tarea', 'id_clasificacion', 'tiempo_ejecucion', 'tiempo_desplazamiento'], 'required'],
            [['ejecuciones', 'usuario_id', 'activate', 'id_accion', 'id_ejecucion', 'id_tipo_tarea', 'actividad', 'id_parte', 'id_clasificacion', 'id_complemento','id_tipo_seguridad_componente','tipo_cumplimiento'], 'integer'],
            [['fecha_creacion', 'tiempo_ejecucion', 'tiempo_desplazamiento'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['complemento'], 'string', 'max' => 255],
            // [['agrupacion_tarea'], 'string', 'max' => 255], // Se quita porque genera problemas por ser select2 multiple
            [['id_accion'], 'exist', 'skipOnError' => true, 'targetClass' => Accion::className(), 'targetAttribute' => ['id_accion' => 'id_accion']],
            [['id_clasificacion'], 'exist', 'skipOnError' => true, 'targetClass' => Clasificacion::className(), 'targetAttribute' => ['id_clasificacion' => 'id_clasificacion']],
            [['id_complemento'], 'exist', 'skipOnError' => true, 'targetClass' => Complemento::className(), 'targetAttribute' => ['id_complemento' => 'id_complemento']],
            [['id_ejecucion'], 'exist', 'skipOnError' => true, 'targetClass' => Ejecucion::className(), 'targetAttribute' => ['id_ejecucion' => 'id_ejecucion']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_tipo_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => TipoTarea::className(), 'targetAttribute' => ['id_tipo_tarea' => 'id_tipo_tarea']],
			[['id_tipo_seguridad_componente'], 'exist', 'skipOnError' => true, 'targetClass' => TipoSeguridadComponente::className(), 'targetAttribute' => ['id_tipo_seguridad_componente' => 'id_tipo_seguridad_componente']], 
		];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'codigo' => 'Codigo',
            'complemento' => 'Complemento',
            'ejecuciones' => 'Nro Ejecuciones',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_accion' => 'Acción',
            'id_ejecucion' => 'Ejecución',
            'id_tipo_tarea' => 'Tipo Tarea',
            'actividad' => 'Actividad',
            'id_parte' => 'Id Parte',
            'id_clasificacion' => 'Proceso',
            'tiempo_ejecucion' => 'Tiempo Ejecución',
            'tiempo_desplazamiento' => 'T. Desplazamiento',
            'nodo_padre' => 'Padre',
            'id_complemento' => 'Id Complemento',
            'id_tipo_seguridad_componente' => 'Tipo seguridad componente',
            'tipo_cumplimiento' => 'Legalidad',
            'agrupacion_tarea' => 'Tipo agrupador - agrupador tarea',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramientaTareaTeoricas()
    {
        return $this->hasMany(HerramientaTareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteTareaTeoricas()
    {
        return $this->hasMany(ParteTareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['id_parte' => 'id_parte'])->viaTable('parte_tarea_teorica', ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlanTrabajoTareaTareaTeoricas()
    {
        return $this->hasMany(PlanTrabajoTareaTareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsabilidadAutoridadTareaTeoricas()
    {
        return $this->hasMany(ResponsabilidadAutoridadTareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticas()
    {
        return $this->hasMany(TareaPolitica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccion()
    {
        return $this->hasOne(Accion::className(), ['id_accion' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacion()
    {
        return $this->hasOne(Clasificacion::className(), ['id_clasificacion' => 'id_clasificacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getComplemento0()
    {
        return $this->hasOne(Complemento::className(), ['id_complemento' => 'id_complemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEjecucion()
    {
        return $this->hasOne(Ejecucion::className(), ['id_ejecucion' => 'id_ejecucion']);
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
	public function getTipoSeguridadComponente()
	{
		return $this->hasOne(TipoSeguridadComponente::className(), ['id_tipo_seguridad_componente' => 'id_tipo_seguridad_componente']);
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoTarea()
    {
        return $this->hasOne(TipoTarea::className(), ['id_tipo_tarea' => 'id_tipo_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricaNivelAdmins()
    {
        return $this->hasMany(TareaTeoricaNivelAdmin::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricaCargos()
    {
        return $this->hasMany(TareaTeoricaCargo::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
