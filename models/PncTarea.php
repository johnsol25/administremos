<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pnc_tarea".
 *
 * @property int $id_pnc_tarea
 * @property string $fecha_pnc
 * @property int $id_tarea
 * @property int $id_parte
 * @property int $id_parte_marca
 * @property int $id_orden_trabajo
 * @property int $id_tarea_montaje
 * @property int $id_orden_trabajo_montaje
 * @property int $id_empleado
 * @property int $id_proveedor
 * @property int $id_momento_deteccion
 * @property int $id_sintoma
 * @property int $id_causa_basica
 * @property int $id_causa_inmediata
 * @property int $id_zona_maquina
 * @property string $observacion_no_conformidad
 * @property string $proceso 1- planeacion 2-programacion 3-ejecucion 4-cierre
 * @property int $id_empresa
 * @property int $activate
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property string $fecha_actualizacion
 * @property int $usuario_id_actualizacion
 *
 * @property CierrePnc[] $cierrePncs
 * @property EnvioGarantiaPnc[] $envioGarantiaPncs
 * @property CausaBasica $causaBasica
 * @property CausaInmediata $causaInmediata
 * @property Empleado $empleado
 * @property Empresa $empresa
 * @property MomentoDeteccion $momentoDeteccion
 * @property OrdenTrabajo $ordenTrabajo
 * @property ParteMarca $parteMarca
 * @property Parte $parte
 * @property Proveedor $proveedor
 * @property Sintoma $sintoma
 * @property Tarea $tarea
 * @property Usuario $usuarioIdActualizacion
 * @property Usuario $usuario
 * @property ZonaMaquina $zonaMaquina
 * @property ProveedorPnc[] $proveedorPncs
 * @property SoportePncTarea[] $soportePncTareas
 */
class PncTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pnc_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_pnc', 'id_empleado', 'id_momento_deteccion', 'id_sintoma', 'proceso', 'id_empresa', 'activate', 'usuario_id'], 'required'],
            [['fecha_pnc', 'fecha_creacion', 'fecha_actualizacion'], 'safe'],
            [['id_tarea', 'id_parte', 'id_parte_marca', 'id_orden_trabajo', 'id_tarea_montaje', 'id_orden_trabajo_montaje', 'id_empleado', 'id_proveedor', 'id_momento_deteccion', 'id_sintoma', 'id_causa_basica', 'id_causa_inmediata', 'id_zona_maquina', 'id_empresa', 'activate', 'usuario_id', 'usuario_id_actualizacion'], 'integer'],
            [['observacion_no_conformidad'], 'string'],
            [['proceso'], 'string', 'max' => 15],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
            [['id_causa_inmediata'], 'exist', 'skipOnError' => true, 'targetClass' => CausaInmediata::className(), 'targetAttribute' => ['id_causa_inmediata' => 'id_causa_inmediata']],
            [['id_empleado'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado' => 'id_empleado']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_momento_deteccion'], 'exist', 'skipOnError' => true, 'targetClass' => MomentoDeteccion::className(), 'targetAttribute' => ['id_momento_deteccion' => 'id_momento_deteccion']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::className(), 'targetAttribute' => ['id_proveedor' => 'id_proveedor']],
            [['id_sintoma'], 'exist', 'skipOnError' => true, 'targetClass' => Sintoma::className(), 'targetAttribute' => ['id_sintoma' => 'id_sintoma']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
            [['usuario_id_actualizacion'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id_actualizacion' => 'id']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pnc_tarea' => 'Id Pnc',
            'fecha_pnc' => 'Fecha Pnc',
            'id_tarea' => 'Tarea mantenimiento PNC',
            'id_parte' => 'Referencia Inteligente',
            'id_parte_marca' => 'Extensión',
            'id_orden_trabajo' => 'Orden Trabajo PNC',
            'id_tarea_montaje' => 'Tarea mantenimiento montaje',
            'id_orden_trabajo_montaje' => 'Orden Trabajo montaje',
            'id_empleado' => 'Empleado que reporta PNC',
            'id_proveedor' => 'Nombre proveedor',
            'id_momento_deteccion' => 'Momento Detección',
            'id_sintoma' => 'Síntoma',
            'id_causa_basica' => 'Causa Básica',
            'id_causa_inmediata' => 'Causa Inmediata',
            'id_zona_maquina' => 'Zona Máquina',
            'observacion_no_conformidad' => 'Observacion No Conformidad',
            'proceso' => 'Proceso',
            'id_empresa' => 'Id Empresa',
            'activate' => 'Estado',
            'fecha_creacion' => 'Fecha Creación',
            'usuario_id' => 'Usuario Creador',
            'fecha_actualizacion' => 'Fecha Actualización',
            'usuario_id_actualizacion' => 'Usuario Actualización',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCierrePncs()
    {
        return $this->hasMany(CierrePnc::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEnvioGarantiaPncs()
    {
        return $this->hasMany(EnvioGarantiaPnc::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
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
    public function getEmpleado()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMomentoDeteccion()
    {
        return $this->hasOne(MomentoDeteccion::className(), ['id_momento_deteccion' => 'id_momento_deteccion']);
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
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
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
    public function getProveedor()
    {
        return $this->hasOne(Proveedor::className(), ['id_proveedor' => 'id_proveedor']);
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
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarioIdActualizacion()
    {
        return $this->hasOne(Usuario::className(), ['id' => 'usuario_id_actualizacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuario()
    {
        return $this->hasOne(Usuario::className(), ['id' => 'usuario_id']);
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
    public function getProveedorPncs()
    {
        return $this->hasMany(ProveedorPnc::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSoportePncTareas()
    {
        return $this->hasMany(SoportePncTarea::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
    }
}
