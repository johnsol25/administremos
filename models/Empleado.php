<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado".
 *
 * @property int $id_empleado
 * @property string $codigo
 * @property int $nro_identificacion
 * @property string $tipo_identificacion
 * @property string $fecha_expedicion
 * @property int $id_ciudad_expedicion
 * @property string $foto
 * @property string $nombre
 * @property string $apellido
 * @property int $celular
 * @property int $telefono
 * @property string $direccion
 * @property string $fecha_nacimiento
 * @property int $id_ciudad_nacimiento
 * @property string $correo_electronico
 * @property string $acciones_seguridad_vial
 * @property string $fecha_ingreso
 * @property string $fecha_retiro
 * @property int $anios_experiencia_conduccion
 * @property string $capacitaciones
 * @property string $sanciones
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_genero
 * @property int $id_categoria_licencia
 * @property int $id_grupo_trabajo
 * @property int $id_grupo_sanguineo
 * @property int $id_estado_civil
 * @property int $id_nivel_educativo
 * @property int $nro_contrato_actual
 * @property string $valor_sueldo_basico_actual
 * @property int $id_tipo_nomina
 * @property int $id_tipo_contrato
 * @property int $id_empresa
 * @property string $firma
 * @property int $id_ubicacion centro costo 
 * @property int $id_padrino
 * @property int $is_funcionario
 * @property int $id_actor_vial
 * @property string $nombre_contacto
 * @property string $telefono_contacto
 * @property int $id_proveedor
 *
 * @property Activo[] $activos
 * @property AlertaEmpleado[] $alertaEmpleados
 * @property Alerta[] $alertas
 * @property CausaParadaTareaTarea[] $causaParadaTareaTareas
 * @property ActorVial $actorVial
 * @property Ciudad $ciudadExpedicion
 * @property NivelCargo $nivelCargo
 * @property Ciudad $ciudadNacimiento
 * @property Empresa $empresa
 * @property Proveedor $proveedor
 * @property Documento[] $documentos
 * @property CategoriaLicencia $categoriaLicencia
 * @property Genero $genero
 * @property GrupoTrabajo $grupoTrabajo
 * @property Empleado $padrino
 * @property Empleado[] $empleados
 * @property TipoContrato $tipoContrato
 * @property EmpleadoActivo[] $empleadoActivos
 * @property EmpleadoCargo[] $empleadoCargos
 * @property Cargo[] $cargos
 * @property EmpleadoContrato[] $empleadoContratos
 * @property EmpleadoEmpleadoAtributo[] $empleadoEmpleadoAtributos
 * @property EmpleadoAtributo[] $empleadoAtributos
 * @property EmpleadoEstado[] $empleadoEstados
 * @property Estado[] $estados
 * @property EmpleadoOficio[] $empleadoOficios
 * @property Oficio[] $oficios
 * @property EmpleadoRestriccion[] $empleadoRestriccions
 * @property Fuec[] $fuecs
 * @property FuecConductor[] $fuecConductors
 * @property HistorialPadrinoEmpleado[] $historialPadrinoEmpleados
 * @property HistorialPadrinoEmpleado[] $historialPadrinoEmpleados0
 * @property IndicadorDesempeno[] $indicadorDesempenos
 * @property InspeccionActivoEmpleado[] $inspeccionActivoEmpleados
 * @property MatrizPolivalenciaEmpleado[] $matrizPolivalenciaEmpleados
 * @property Novedad[] $novedads
 * @property OrdenTrabajoEmpleado[] $ordenTrabajoEmpleados
 * @property Prueba[] $pruebas
 * @property Prueba[] $pruebas0
 * @property Prueba[] $pruebas1
 * @property Responsable[] $responsables
 * @property TareaEmpleado[] $tareaEmpleados
 * @property TareaTeoricaCargoEmpleado[] $tareaTeoricaCargoEmpleados
 * @property UsuarioEmpleado[] $usuarioEmpleados
 * @property Usuario[] $ids
 */
class Empleado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo','nro_identificacion', 'tipo_identificacion', 'nombre', 'apellido', 'fecha_ingreso', 'is_funcionario', 'usuario_id', 'id_genero', 'id_empresa', 'activate'], 'required'],
			[['telefono', 'celular', 'anios_experiencia_conduccion', 'usuario_id', 'activate', 'id_genero', 'id_categoria_licencia', 'id_tipo_contrato', 'id_empresa', 'id_ubicacion','id_padrino', 'id_ciudad_expedicion', 'id_nivel_educativo', 'id_ciudad_nacimiento', 'id_grupo_sanguineo', 'id_estado_civil','nro_contrato_actual', 'id_tipo_nomina', 'id_tipo_contrato', 'id_empresa', 'id_ubicacion', 'id_padrino', 'is_funcionario', 'id_actor_vial', 'id_nivel_cargo'], 'integer'],
			[['fecha_nacimiento', 'fecha_ingreso', 'fecha_retiro', 'fecha_expedicion', 'fecha_creacion', 'foto', 'firma'], 'safe'],
			[['acciones_seguridad_vial', 'capacitaciones', 'sanciones', 'firma'], 'string'],
			[['valor_sueldo_basico_actual'], 'number', 'max' => 9999999999],
            [['codigo'], 'string', 'max' => 50],
            [['nombre_contacto', 'telefono_contacto'], 'string', 'max' => 255],
            [['direccion'], 'string', 'max' => 100],
            [['tipo_identificacion'], 'string', 'max' => 20],
			[['nro_identificacion'], 'integer', 'max' => 99999999999999],
            [['celular'], 'string', 'max' => 10],
            [['celular'], 'string', 'min' => 10],
			[['telefono'], 'string', 'max' => 9],
			[['telefono'], 'string', 'min' => 0],
            [['anios_experiencia_conduccion'], 'integer', 'min' => 0],
            [['nombre', 'apellido', 'correo_electronico'], 'string', 'max' => 255],
            [['foto'], 'string', 'max' => 2000],
            [['id_nivel_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => NivelCargo::className(), 'targetAttribute' => ['id_nivel_cargo' => 'id_nivel_cargo']],
            [['id_categoria_licencia'], 'exist', 'skipOnError' => true, 'targetClass' => CategoriaLicencia::className(), 'targetAttribute' => ['id_categoria_licencia' => 'id_categoria_licencia']],
            [['id_genero'], 'exist', 'skipOnError' => true, 'targetClass' => Genero::className(), 'targetAttribute' => ['id_genero' => 'id_genero']],
            [['id_grupo_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => GrupoTrabajo::className(), 'targetAttribute' => ['id_grupo_trabajo' => 'id_grupo_trabajo']],
            [['id_padrino'], 'exist', 'skipOnError' => true, 'targetClass' => Empleado::className(), 'targetAttribute' => ['id_padrino' => 'id_empleado']],
            [['id_actor_vial'], 'exist', 'skipOnError' => true, 'targetClass' => ActorVial::className(), 'targetAttribute' => ['id_actor_vial' => 'id_actor_vial']],
			[['id_tipo_contrato'], 'exist', 'skipOnError' => true, 'targetClass' => TipoContrato::className(), 'targetAttribute' => ['id_tipo_contrato' => 'id_tipo_contrato']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
            [['id_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::className(), 'targetAttribute' => ['id_proveedor' => 'id_proveedor']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado' => 'Id Empleado',
            'codigo' => 'Código Interno',
            'nro_identificacion' => 'Nro Identificación',
            'tipo_identificacion' => 'Tipo Identificación',
            'fecha_expedicion' => 'Fecha Expedición',
            'id_ciudad_expedicion' => 'Ciudad Expedición',
            'foto' => 'Foto',
            'nombre' => 'Nombre',
            'apellido' => 'Apellido',
            'telefono' => 'Télefono fijo',
            'celular' => 'Celular',
            'direccion' => 'Dirección',
            'fecha_nacimiento' => 'Fecha Nacimiento',
            'id_ciudad_nacimiento' => 'Ciudad Nacimiento',
            'correo_electronico' => 'Correo Eléctronico',
            'acciones_seguridad_vial' => 'Acciones Seguridad Vial',
            'fecha_ingreso' => 'Fecha Ingreso',
            'fecha_retiro' => 'Fecha Retiro',
            'anios_experiencia_conduccion' => 'Años Experiencia',                
            'capacitaciones' => 'Digitar capacitaciones',
            'sanciones' => 'Digitar sanciones',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_genero' => 'Género',
            'id_categoria_licencia' => 'Categoria Licencia',
            'id_grupo_trabajo' => 'Grupo Trabajo',
            'id_grupo_sanguineo' => 'Grupo Sanguíneo',
            'id_estado_civil' => 'Estado Civil',
            'id_nivel_educativo' => 'Nivel Educativo',
            'nro_contrato_actual' => 'Nro Contrato Actual',
            'valor_sueldo_basico_actual' => 'Valor Sueldo Básico Actual($)',
			'id_tipo_nomina' => 'Tipo Nómina',
            'id_tipo_contrato' => 'Tipo Contrato',
            'id_empresa' => 'Id Empresa',
			'firma' => 'Firma',
			'id_ubicacion' => 'Centro De Costo',
            'id_padrino' => 'Padrino',
            'is_funcionario' => 'Es Funcionario',
            'cargo' => 'Cargo',
            'area' => 'Proceso',
            'id_actor_vial' => 'Actor Vial',
            'nombre_contacto' => 'Nombre Contacto',
            'telefono_contacto' => 'Teléfono Contacto',
            'id_proveedor' => 'Proveedor',
            'id_nivel_cargo' => 'Nivel Cargo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivos()
    {
        return $this->hasMany(Activo::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlertaEmpleados()
    {
        return $this->hasMany(AlertaEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlertas()
    {
        return $this->hasMany(Alerta::className(), ['id_alerta' => 'id_alerta'])->viaTable('alerta_empleado', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaParadaTareaTareas()
    {
        return $this->hasMany(CausaParadaTareaTarea::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudadExpedicion()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad_expedicion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudadNacimiento()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad_nacimiento']);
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
    public function getNivelCargo()
    {
        return $this->hasOne(NivelCargo::className(), ['id_nivel_cargo' => 'id_nivel_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategoriaLicencia()
    {
        return $this->hasOne(CategoriaLicencia::className(), ['id_categoria_licencia' => 'id_categoria_licencia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGenero()
    {
        return $this->hasOne(Genero::className(), ['id_genero' => 'id_genero']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoTrabajo()
    {
        return $this->hasOne(GrupoTrabajo::className(), ['id_grupo_trabajo' => 'id_grupo_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPadrino()
    {
        return $this->hasOne(Empleado::className(), ['id_empleado' => 'id_padrino']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActorVial()
    {
        return $this->hasOne(ActorVial::className(), ['id_actor_vial' => 'id_actor_vial']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_padrino' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoContrato()
    {
        return $this->hasOne(TipoContrato::className(), ['id_tipo_contrato' => 'id_tipo_contrato']);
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
    public function getEmpleadoActivos()
    {
        return $this->hasMany(EmpleadoActivo::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoCargos()
    {
        return $this->hasMany(EmpleadoCargo::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargo::className(), ['id_cargo' => 'id_cargo'])->viaTable('empleado_cargo', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoContratos()
    {
        return $this->hasMany(EmpleadoContrato::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoEmpleadoAtributos()
    {
        return $this->hasMany(EmpleadoEmpleadoAtributo::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoAtributos()
    {
        return $this->hasMany(EmpleadoAtributo::className(), ['id_empleado_atributo' => 'id_empleado_atributo'])->viaTable('empleado_empleado_atributo', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoEstados()
    {
        return $this->hasMany(EmpleadoEstado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstados()
    {
        return $this->hasMany(Estado::className(), ['id_estado' => 'id_estado'])->viaTable('empleado_estado', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoOficios()
    {
        return $this->hasMany(EmpleadoOficio::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOficios()
    {
        return $this->hasMany(Oficio::className(), ['id_oficio' => 'id_oficio'])->viaTable('empleado_oficio', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoRestriccions()
    {
        return $this->hasMany(EmpleadoRestriccion::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecs()
    {
        return $this->hasMany(Fuec::className(), ['id_responsable' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuecConductors()
    {
        return $this->hasMany(FuecConductor::className(), ['id_conductor' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHistorialPadrinoEmpleados()
    {
        return $this->hasMany(HistorialPadrinoEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHistorialPadrinoEmpleados0()
    {
        return $this->hasMany(HistorialPadrinoEmpleado::className(), ['id_padrino' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorDesempenos()
    {
        return $this->hasMany(IndicadorDesempeno::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInspeccionActivoEmpleados()
    {
        return $this->hasMany(InspeccionActivoEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMatrizPolivalenciaEmpleados()
    {
        return $this->hasMany(MatrizPolivalenciaEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNovedads()
    {
        return $this->hasMany(Novedad::className(), ['empleado_id' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajoEmpleados()
    {
        return $this->hasMany(OrdenTrabajoEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPruebas()
    {
        return $this->hasMany(Prueba::className(), ['id_evaluador' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPruebas0()
    {
        return $this->hasMany(Prueba::className(), ['id_evaluado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPruebas1()
    {
        return $this->hasMany(Prueba::className(), ['usuario_id' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsables()
    {
        return $this->hasMany(Responsable::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaEmpleados()
    {
        return $this->hasMany(TareaEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricaCargoEmpleados()
    {
        return $this->hasMany(TareaTeoricaCargoEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarioEmpleados()
    {
        return $this->hasMany(UsuarioEmpleado::className(), ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIds()
    {
        return $this->hasMany(Usuario::className(), ['id' => 'id'])->viaTable('usuario_empleado', ['id_empleado' => 'id_empleado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_empleado' => 'id_empleado']);
    }
}