<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empresa".
 *
 * @property int $id_empresa
 * @property string $identificacion
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property string $logo
 * @property string $direccion
 * @property int $celular
 * @property int $telefono
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tipo_empresa
 * @property int $id_localidad
 * @property int $nro_resolucion_habilitacion
 * @property string $fecha_habilitacion
 * @property int $id_empleado_representante_legal
 * @property int $id_misionalidad
 * @property int $id_tamano_organizacion
 *
 * @property Accion[] $accions
 * @property Area[] $areas
 * @property Cargo[] $cargos
 * @property CategoriaLicencia[] $categoriaLicencias
 * @property CausaBasica[] $causaBasicas
 * @property CausaInmediata[] $causaInmediatas
 * @property CausaParadaTarea[] $causaParadaTareas
 * @property Ciudad[] $ciudads
 * @property ClaseActivo[] $claseActivos
 * @property ClasificacionAbc[] $clasificacionAbcs
 * @property ClasificacionConfiabilidadRrhh[] $clasificacionConfiabilidadRrhhs
 * @property ClasificacionEtapaCompetencia[] $clasificacionEtapaCompetencias
 * @property ClasificacionResultadoEsperado[] $clasificacionResultadoEsperados
 * @property Continente[] $continentes
 * @property Contratante[] $contratantes
 * @property CriterioCalculo[] $criterioCalculos
 * @property Criticidad[] $criticidads
 * @property Departamento[] $departamentos
 * @property EmpleadoAtributo[] $empleadoAtributos
 * @property Localidad $localidad
 * @property TipoEmpresa $tipoEmpresa
 * @property EstadoControlActivos[] $estadoControlActivos
 * @property Frecuencia[] $frecuencias
 * @property Fuec[] $fuecs
 * @property GrupoInventario[] $grupoInventarios
 * @property GrupoTrabajo[] $grupoTrabajos
 * @property Herramienta[] $herramientas
 * @property IndicadorPesv[] $indicadorPesvs
 * @property Localidad[] $localidads
 * @property Empleado $empleadoRepresentanteLegal
 * @property LugarAlmacenamiento[] $lugarAlmacenamientos
 * @property LugarOperacion[] $lugarOperacions
 * @property Modelo[] $modelos
 * @property ModoDeteccion[] $modoDeteccions
 * @property MonitoreoCondicion[] $monitoreoCondicions
 * @property NormaIso[] $normaIsos
 * @property Oficio[] $oficios
 * @property Pais[] $pais
 * @property ParametrosAplicacion[] $parametrosAplicacions
 * @property ParteAtributo[] $parteAtributos
 * @property PermisoTrabajo[] $permisoTrabajos
 * @property Prioridad[] $prioridads
 * @property Prueba[] $pruebas
 * @property Restriccion[] $restriccions
 * @property Sintoma[] $sintomas
 * @property SistemaMedida[] $sistemaMedidas
 * @property Subproceso[] $subprocesos
 * @property Tematica[] $tematicas
 * @property TematicaBitacora[] $tematicaBitacoras
 * @property TipoActivo[] $tipoActivos
 * @property TipoDocumentoSig[] $tipoDocumentoSigs
 * @property TipoPolitica[] $tipoPoliticas
 * @property TipoServicio[] $tipoServicios
 * @property VersionPesv[] $versionPesvs
 * @property ZonaMaquina[] $zonaMaquinas
 */
class Empresa extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empresa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['identificacion', 'codigo', 'nombre', 'descripcion', 'logo', 'usuario_id', 'id_tipo_empresa', 'id_localidad'], 'required'],
            [['descripcion'], 'string'],
            [['celular', 'telefono', 'usuario_id', 'activate', 'id_tipo_empresa', 'id_localidad', 'nro_resolucion_habilitacion', 'id_empleado_representante_legal', 'id_misionalidad', 'id_tamano_organizacion'], 'integer'],
            [['fecha_creacion', 'fecha_habilitacion'], 'safe'],
            [['identificacion'], 'string', 'max' => 20],
            [['codigo', 'logo', 'direccion'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['id_empleado_representante_legal'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_empleado_representante_legal' => 'id_empleado']],
            [['id_localidad'], 'exist', 'skipOnError' => true, 'targetClass' => Localidad::className(), 'targetAttribute' => ['id_localidad' => 'id_localidad']],
            [['id_tipo_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => TipoEmpresa::className(), 'targetAttribute' => ['id_tipo_empresa' => 'id_tipo_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empresa' => 'Id Empresa',
            'identificacion' => 'Nit',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'logo' => 'Logo',
            'direccion' => 'Dirección',
            'celular' => 'Celular',
            'telefono' => 'Teléfono',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_tipo_empresa' => 'Tipo Empresa',
            'id_localidad' => 'Localidad',
            'nro_resolucion_habilitacion' => 'Nro Resolución Habilitación',
            'fecha_habilitacion' => 'Fecha Habilitación',
            'id_empleado_representante_legal' => 'Representante Legal',
            'id_misionalidad' => 'Misionalidad',
            'id_tamano_organizacion' => 'Tamaño Organización',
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
    public function getAccions()
    {
        return $this->hasMany(Accion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAreas()
    {
        return $this->hasMany(Area::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategoriaLicencias()
    {
        return $this->hasMany(CategoriaLicencia::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasicas()
    {
        return $this->hasMany(CausaBasica::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediatas()
    {
        return $this->hasMany(CausaInmediata::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaParadaTareas()
    {
        return $this->hasMany(CausaParadaTarea::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudads()
    {
        return $this->hasMany(Ciudad::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClaseActivos()
    {
        return $this->hasMany(ClaseActivo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionAbcs()
    {
        return $this->hasMany(ClasificacionAbc::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionConfiabilidadRrhhs()
    {
        return $this->hasMany(ClasificacionConfiabilidadRrhh::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionEtapaCompetencias()
    {
        return $this->hasMany(ClasificacionEtapaCompetencia::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasificacionResultadoEsperados()
    {
        return $this->hasMany(ClasificacionResultadoEsperado::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContinentes()
    {
        return $this->hasMany(Continente::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContratantes()
    {
        return $this->hasMany(Contratante::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCriterioCalculos()
    {
        return $this->hasMany(CriterioCalculo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCriticidads()
    {
        return $this->hasMany(Criticidad::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoRepresentanteLegal()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_empleado_representante_legal']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDepartamentos()
    {
        return $this->hasMany(Departamento::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoAtributos()
    {
        return $this->hasMany(EmpleadoAtributo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLocalidad()
    {
        return $this->hasOne(Localidad::className(), ['id_localidad' => 'id_localidad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoEmpresa()
    {
        return $this->hasOne(TipoEmpresa::className(), ['id_tipo_empresa' => 'id_tipo_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstadoControlActivos()
    {
        return $this->hasMany(EstadoControlActivos::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrecuencias()
    {
        return $this->hasMany(Frecuencia::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecs()
    {
        return $this->hasMany(Fuec::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoInventarios()
    {
        return $this->hasMany(GrupoInventario::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoTrabajos()
    {
        return $this->hasMany(GrupoTrabajo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramientas()
    {
        return $this->hasMany(Herramienta::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesvs()
    {
        return $this->hasMany(IndicadorPesv::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLocalidads()
    {
        return $this->hasMany(Localidad::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLugarAlmacenamientos()
    {
        return $this->hasMany(LugarAlmacenamiento::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLugarOperacions()
    {
        return $this->hasMany(LugarOperacion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModelos()
    {
        return $this->hasMany(Modelo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModoDeteccions()
    {
        return $this->hasMany(ModoDeteccion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMonitoreoCondicions()
    {
        return $this->hasMany(MonitoreoCondicion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNormaIsos()
    {
        return $this->hasMany(NormaIso::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOficios()
    {
        return $this->hasMany(Oficio::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPais()
    {
        return $this->hasMany(Pais::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParametrosAplicacions()
    {
        return $this->hasMany(ParametrosAplicacion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteAtributos()
    {
        return $this->hasMany(ParteAtributo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPermisoTrabajos()
    {
        return $this->hasMany(PermisoTrabajo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPrioridads()
    {
        return $this->hasMany(Prioridad::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPruebas()
    {
        return $this->hasMany(Prueba::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRestriccions()
    {
        return $this->hasMany(Restriccion::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSintomas()
    {
        return $this->hasMany(Sintoma::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSistemaMedidas()
    {
        return $this->hasMany(SistemaMedida::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubprocesos()
    {
        return $this->hasMany(Subproceso::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicas()
    {
        return $this->hasMany(Tematica::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacoras()
    {
        return $this->hasMany(TematicaBitacora::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoActivos()
    {
        return $this->hasMany(TipoActivo::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoDocumentoSigs()
    {
        return $this->hasMany(TipoDocumentoSig::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoPoliticas()
    {
        return $this->hasMany(TipoPolitica::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoServicios()
    {
        return $this->hasMany(TipoServicio::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesvs()
    {
        return $this->hasMany(VersionPesv::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getZonaMaquinas()
    {
        return $this->hasMany(ZonaMaquina::className(), ['id_empresa' => 'id_empresa']);
    }
}
