<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alistamiento".
 *
 * @property int $id_alistamiento
 * @property string $fecha_reporte
 * @property string $novedad
 * @property string $Kilometraje
 * @property string $combustible
 * @property string $instruccion_recibida
 * @property string $fecha_reparacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property int $id_pregunta
 * @property string $nro_revision
 * @property string $key_firebase
 * @property string $tipo 1-REVISION PREOPERACIONAL, 2-ALISTAMIENTO SUPERFICIAL , 3-ALISTAMIENTO PROFUNDO
 * @property int $descartada
 * @property int $usuario_descarta
 * @property int $id_modo_deteccion
 * @property int $id_variable_control
 * @property double $valor_variable
 * @property string $motivo_descarte
 * @property string $notas_descarte
 * @property string $fecha_descarte
 * @property int $id_empleado_responsable
 * @property int $id_lugar_operacion
 * @property string $id_empleado_operador
 * @property int $id_empleado_atiende_novedad
 * @property int $id_inspeccion_activo
 * @property int $id_area
 * @property int $id_tipo_alistamiento
 * @property int $id_subproceso
 * @property int $solucionada
 * @property int $id_solucion_novedad
 * @property string $fecha_solucion
 * @property int $usuario_solucion
 * @property string $id_sistema_operaciones
 * @property int $id_causa_devolucion_patio
 * @property string $condiciones_revision_app
 * @property string $ubicacion_app
 *
 * @property Activo $activo
 * @property Area $area
 * @property CausaBasica $causaDevolucionPatio
 * @property Empleado $empleadoAtiendeNovedad
 * @property InspeccionActivo $inspeccionActivo
 * @property LugarOperacion $lugarOperacion
 * @property ModoDeteccion $modoDeteccion
 * @property SolucionNovedad $solucionNovedad
 * @property Subproceso $subproceso
 * @property TipoAlistamiento $tipoAlistamiento
 * @property Usuario $usuario
 * @property HistorialCambiosAlistamiento[] $historialCambiosAlistamientos
 * @property SoporteAlistamiento[] $soporteAlistamientos
 */
class Alistamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alistamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_reporte', 'fecha_reparacion', 'fecha_creacion', 'fecha_descarte', 'fecha_solucion'], 'safe'],
            [['novedad', 'combustible', 'usuario_id', 'nro_revision', 'id_variable_control', 'valor_variable', 'id_area'], 'required'],
            [['novedad', 'instruccion_recibida', 'motivo_descarte', 'notas_descarte'], 'string'],
            [['Kilometraje', 'combustible', 'valor_variable'], 'number'],
            [['usuario_id', 'activate', 'id_activo', 'id_pregunta', 'nro_revision', 'descartada', 'usuario_descarta', 'id_modo_deteccion', 'id_variable_control', 'id_empleado_responsable', 'id_lugar_operacion', 'id_empleado_atiende_novedad', 'id_inspeccion_activo', 'id_area', 'id_tipo_alistamiento', 'id_subproceso', 'solucionada', 'id_solucion_novedad', 'usuario_solucion', 'id_causa_devolucion_patio'], 'integer'],
            [['codigo', 'id_sistema_operaciones'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['key_firebase'], 'string', 'max' => 30],
            [['tipo'], 'string', 'max' => 5],
            [['id_empleado_operador', 'condiciones_revision_app', 'ubicacion_app'], 'string', 'max' => 255],
            [['id_activo', 'codigo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo' => 'codigo']],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_causa_devolucion_patio'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_devolucion_patio' => 'id_causa_basica']],
            [['id_empleado_atiende_novedad'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado_atiende_novedad' => 'id_empleado']],
            [['id_inspeccion_activo'], 'exist', 'skipOnError' => true, 'targetClass' => InspeccionActivo::className(), 'targetAttribute' => ['id_inspeccion_activo' => 'id_inspeccion_activo']],
            [['id_lugar_operacion'], 'exist', 'skipOnError' => true, 'targetClass' => LugarOperacion::className(), 'targetAttribute' => ['id_lugar_operacion' => 'id_lugar_operacion']],
            [['id_modo_deteccion'], 'exist', 'skipOnError' => true, 'targetClass' => ModoDeteccion::className(), 'targetAttribute' => ['id_modo_deteccion' => 'id_modo_deteccion']],
            [['id_solucion_novedad'], 'exist', 'skipOnError' => true, 'targetClass' => SolucionNovedad::className(), 'targetAttribute' => ['id_solucion_novedad' => 'id_solucion_novedad']],
            [['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
            [['id_tipo_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAlistamiento::className(), 'targetAttribute' => ['id_tipo_alistamiento' => 'id_tipo_alistamiento']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Usuario::className(), 'targetAttribute' => ['usuario_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alistamiento' => 'Id Alistamiento',
            'fecha_reporte' => 'Fecha Reporte',
            'novedad' => 'Novedad',
            'Kilometraje' => 'Kilometraje',
            'combustible' => 'Combustible',
            'instruccion_recibida' => 'Observaciones',
            'fecha_reparacion' => 'Fecha Reparacion',
            'usuario_id' => 'Revisión Por',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'id_activo' => 'Activo',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'id_pregunta' => 'Id Pregunta',
            'nro_revision' => 'Nro Revision',
            'key_firebase' => 'Key Firebase',
            'tipo' => 'Tipo',
            'descartada' => 'Descartada',
            'usuario_descarta' => 'Usuario Descarta',
            'id_modo_deteccion' => 'Id Modo Deteccion',
            'id_variable_control' => 'Variable Control',
            'valor_variable' => 'Valor Variable',
            'motivo_descarte' => 'Motivo Descarte',
            'notas_descarte' => 'Notas Descarte',
            'fecha_descarte' => 'Fecha Descarte',
            'id_empleado_responsable' => 'Empleado Responsable',
            'id_lugar_operacion' => 'Id Lugar Operacion',
            'id_empleado_operador' => 'Operador',
            'id_empleado_atiende_novedad' => 'Empleado Atiende Novedad',
            'id_inspeccion_activo' => 'Id Inspeccion Activo',
            'id_area' => 'Id Area',
            'id_tipo_alistamiento' => 'Tipo Alistamiento',
            'id_subproceso' => 'Subproceso',
            'solucionada' => 'Solucionada',
            'id_solucion_novedad' => 'Solucion Novedad',
            'fecha_solucion' => 'Fecha Solucion',
            'usuario_solucion' => 'Usuario Solucion',
            'id_sistema_operaciones' => 'Id sistema gestor',
            'id_causa_devolucion_patio' => 'Causa Devolucion Patio',
            'condiciones_revision_app' => 'Condiciones Revision App',
            'ubicacion_app' => 'Ubicacion App',
        ];
    }

	public function beforeSave($argumento=null)
	{
		// Tipo letra configuracion sistema
		if(Yii::$app->params['tipo_letra'] == 'none'){
		}
		if(Yii::$app->params['tipo_letra'] == 'uppercase'){
			$this->attributes = array_map('strtoupper',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'lowercase'){
			$this->attributes = array_map('strtolower',$this->attributes);
		}
		if(Yii::$app->params['tipo_letra'] == 'capitalize'){
			$this->attributes = array_map('ucwords',$this->attributes);
		}

		return true;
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
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaDevolucionPatio()
    {
        return $this->hasOne(CausaBasica::className(), ['id_causa_basica' => 'id_causa_devolucion_patio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoAtiendeNovedad()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado_atiende_novedad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInspeccionActivo()
    {
        return $this->hasOne(InspeccionActivo::className(), ['id_inspeccion_activo' => 'id_inspeccion_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLugarOperacion()
    {
        return $this->hasOne(LugarOperacion::className(), ['id_lugar_operacion' => 'id_lugar_operacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModoDeteccion()
    {
        return $this->hasOne(ModoDeteccion::className(), ['id_modo_deteccion' => 'id_modo_deteccion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSolucionNovedad()
    {
        return $this->hasOne(SolucionNovedad::className(), ['id_solucion_novedad' => 'id_solucion_novedad']);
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
    public function getTipoAlistamiento()
    {
        return $this->hasOne(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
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
    public function getHistorialCambiosAlistamientos()
    {
        return $this->hasMany(HistorialCambiosAlistamiento::className(), ['id_alistamiento' => 'id_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSoporteAlistamientos()
    {
        return $this->hasMany(SoporteAlistamiento::className(), ['id_alistamiento' => 'id_alistamiento']);
    }
}