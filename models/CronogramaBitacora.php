<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cronograma_bitacora".
 *
 * @property int $id_cronograma_bitacora
 * @property string $codigo
 * @property string $actividad
 * @property string $estado
 * @property string $fecha_inicio
 * @property string $fecha_terminacion_inicial
 * @property string $fecha_terminacion
 * @property string $responsable_principal
 * @property string $entregable
 * @property string $observacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $cronograma_bitacora_padre_id
 * @property int $id_subproceso
 * @property int $id_modo_deteccion
 * @property int $id_causa_basica
 * @property int $id_prioridad
 * @property int $id_version_pesv
 * @property string $numero_criticidad
 * @property string $porcentaje_avance
 *
 * @property CausaBasica $causaBasica
 * @property Prioridad $prioridad
 * @property Subproceso $subproceso
 * @property VersionPesv $versionPesv
 * @property CronogramaBitacoraFechaSeguimiento[] $cronogramaBitacoraFechaSeguimientos
 * @property CronogramaBitacoraNivel[] $cronogramaBitacoraNivels
 * @property CronogramaBitacoraSeguimiento[] $cronogramaBitacoraSeguimientos
 */
class CronogramaBitacora extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cronograma_bitacora';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['actividad', 'estado', 'fecha_inicio', 'fecha_terminacion_inicial', 'responsable_principal', 'entregable', 'usuario_id', 'id_subproceso', 'id_modo_deteccion', 'id_prioridad', 'id_version_pesv'], 'required'],
            [['actividad', 'entregable', 'observacion'], 'string'],
            [['fecha_inicio', 'fecha_terminacion_inicial', 'fecha_terminacion', 'fecha_creacion'], 'safe'],
            [['usuario_id', 'activate', 'cronograma_bitacora_padre_id', 'id_subproceso', 'id_modo_deteccion', 'id_causa_basica', 'id_prioridad', 'id_version_pesv'], 'integer'],
            [['numero_criticidad', 'porcentaje_avance'], 'number'],
            [['codigo'], 'string', 'max' => 50],
            [['estado'], 'string', 'max' => 30],
            [['responsable_principal'], 'string', 'max' => 255],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
            [['id_prioridad'], 'exist', 'skipOnError' => true, 'targetClass' => Prioridad::className(), 'targetAttribute' => ['id_prioridad' => 'id_prioridad']],
            [['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
            [['id_version_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => VersionPesv::className(), 'targetAttribute' => ['id_version_pesv' => 'id_version_pesv']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cronograma_bitacora' => 'Id Cronograma',
            'codigo' => 'Código',
            'actividad' => 'Actividad',
            'estado' => 'Estado',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_terminacion_inicial' => 'Fecha Terminación Inicial',
            'fecha_terminacion' => 'Fecha Terminación',
            'responsable_principal' => 'Responsable Principal',
            'entregable' => 'Entregable',
            'observacion' => 'Observación',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'cronograma_bitacora_padre_id' => 'Actividad Padre',
            'id_subproceso' => 'Subproceso',
            'id_modo_deteccion' => 'Modo Detección',
            'id_causa_basica' => 'Causa Básica',
            'id_prioridad' => 'Id Prioridad',
            'id_version_pesv' => 'Id Version Pesv',
		    'porcentaje_avance' => 'Porcentaje Avance(%)', 
            'numero_criticidad' => 'Número Criticidad', 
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
    public function getPrioridad()
    {
        return $this->hasOne(Prioridad::className(), ['id_prioridad' => 'id_prioridad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubproceso()
    {
        return $this->hasOne(Subproceso::className(), ['id_subproceso' => 'id_subproceso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesv()
    {
        return $this->hasOne(VersionPesv::className(), ['id_version_pesv' => 'id_version_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoraFechaSeguimientos()
    {
        return $this->hasMany(CronogramaBitacoraFechaSeguimiento::className(), ['id_cronograma_bitacora' => 'id_cronograma_bitacora']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNombre(){
        return $this->subproceso->nombre;
    }

	/**
	* @return \yii\db\ActiveQuery
	*/
	public function getCronogramaBitacoraNivels()
	{
		return $this->hasMany(CronogramaBitacoraNivel::className(), ['id_cronograma_bitacora' => 'id_cronograma_bitacora']);
	}

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoraSeguimientos()
    {
        return $this->hasMany(CronogramaBitacoraSeguimiento::className(), ['id_cronograma_bitacora' => 'id_cronograma_bitacora']);
    }
}
