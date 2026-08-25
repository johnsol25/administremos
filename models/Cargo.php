<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cargo".
 *
 * @property int $id_cargo
 * @property string $codigo
 * @property string $nombre
 * @property int $id_area
 * @property int $responsable_ejecucion
 * @property string $valor_bono
 * @property int $cargo_padre_id
 * @property int $nivel_proceso
 * @property string $mision
 * @property string $generalidades
 * @property string $informacion_confidencial
 * @property string $valores_entregados
 * @property string $focos_atencion
 * @property string $informes_entregados
 * @property string $estudios_basicos
 * @property string $estudios_postgrado
 * @property string $otros_conocimientos
 * @property string $experiencia
 * @property string $documentos_requeridos
 * @property int $activos_a_cargo
 * @property int $competencia_cargo_actitud
 * @property int $competencia_cargo_valores
 * @property int $competencia_cargo_trabajo_equipo
 * @property int $competencia_cargo_responsabilidad
 * @property int $competencia_cargo_orientacion
 * @property int $competencia_cargo_comunicacion
 * @property int $competencia_cargo_liderazgo
 * @property int $competencia_cargo_autodirigido
 * @property int $competencia_cargo_automotivado
 * @property int $competencia_cargo_autocontrolado
 * @property int $competencia_cargo_autoformacion
 * @property int $competencia_cargo_serviciocliente
 * @property string $contactos_relaciones_internas_contactos
 * @property string $contactos_relaciones_internas_con_quien
 * @property string $contactos_relaciones_internas_para_que
 * @property string $contactos_relaciones_internas_frecuencia
 * @property string $contactos_relaciones_externas_contactos
 * @property string $contactos_relaciones_externas_con_quien
 * @property string $contactos_relaciones_externas_para_que
 * @property string $contactos_relaciones_externas_frecuencia
 * @property string $condiciones_trabajo_condiciones_ambientales
 * @property string $condiciones_trabajo_nivel_riesgo_ocupacional
 * @property string $condiciones_trabajo_riesgos
 * @property string $responsabilidades_sgi
 * @property int $id_cargo_elaboracion
 * @property int $id_cargo_revision
 * @property int $id_cargo_aprobacion
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_area
 * @property int $responsable_ejecucion
 * @property string $valor_bono
 * @property int $id_empresa
 *
 * @property CampoCargo[] $campoCargos
 * @property Area $area
 * @property Cargo $cargoPadre
 * @property Cargo[] $cargos
 * @property Empresa $empresa
 * @property ClasConfRrhhCargo[] $clasConfRrhhCargos
 * @property DefinicionPruebaCargo[] $definicionPruebaCargos
 * @property EmpleadoCargo[] $empleadoCargos
 * @property Empleado[] $empleados
 * @property HistorialBonoCargo[] $historialBonoCargos
 * @property TareaTeoricaCargo[] $tareaTeoricaCargos
 */
class Cargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'id_area', 'responsable_ejecucion', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['id_area', 'responsable_ejecucion', 'cargo_padre_id', 'nivel_proceso', 'competencia_cargo_actitud', 'competencia_cargo_valores', 'competencia_cargo_trabajo_equipo', 'competencia_cargo_responsabilidad', 'competencia_cargo_orientacion', 'competencia_cargo_comunicacion', 'competencia_cargo_liderazgo', 'competencia_cargo_autodirigido', 'competencia_cargo_automotivado', 'competencia_cargo_autocontrolado', 'competencia_cargo_autoformacion', 'competencia_cargo_serviciocliente', 'id_cargo_elaboracion', 'id_cargo_revision', 'id_cargo_aprobacion', 'ponderacion', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['valor_bono'], 'number','min' => 0, 'max' => 10000000], 
            [['mision', 'generalidades', 'contactos_relaciones_internas_contactos', 'contactos_relaciones_internas_con_quien', 'contactos_relaciones_internas_para_que', 'contactos_relaciones_internas_frecuencia', 'contactos_relaciones_externas_contactos', 'contactos_relaciones_externas_con_quien', 'contactos_relaciones_externas_para_que', 'contactos_relaciones_externas_frecuencia', 'condiciones_trabajo_condiciones_ambientales', 'condiciones_trabajo_nivel_riesgo_ocupacional', 'condiciones_trabajo_riesgos', 'responsabilidades_sgi'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['informacion_confidencial', 'valores_entregados', 'focos_atencion', 'informes_entregados', 'estudios_basicos', 'estudios_postgrado', 'otros_conocimientos', 'experiencia', 'documentos_requeridos', 'activos_a_cargo'], 'string', 'max' => 1500],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['cargo_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['cargo_padre_id' => 'id_cargo']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cargo' => 'Id Cargo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_area' => 'Proceso',
            'responsable_ejecucion' => 'Responsable Ejecución',
            'valor_bono' => 'Valor Bono',
            'cargo_padre_id' => 'Cargo Padre',
            'nivel_proceso' => 'Nivel en el proceso',
            'mision' => 'Misión',
            'generalidades' => 'Generalidades',
            'informacion_confidencial' => 'Información Confidencial',
            'valores_entregados' => 'Dineros o Valores',
            'focos_atencion' => 'Focos Atención',
            'informes_entregados' => 'Informes Entregados',
            'estudios_basicos' => 'Estudios Básicos',
            'estudios_postgrado' => 'Estudios Postgrado',
            'otros_conocimientos' => 'Otros Conocimientos',
            'experiencia' => 'Experiencia',
            'documentos_requeridos' => 'Matrículas, licencias y/o certificaciones requeridas:',
            'activos_a_cargo' => 'Activos A Cargo',
            'competencia_cargo_actitud' => 'Actitud',
            'competencia_cargo_valores' => 'Valores y principios de persona',
            'competencia_cargo_trabajo_equipo' => 'Trabajo en Equipo',
            'competencia_cargo_responsabilidad' => 'Responsabilidad',
            'competencia_cargo_orientacion' => 'Orientación a obtener resultados',
            'competencia_cargo_comunicacion' => 'Comunicación asertiva',
            'competencia_cargo_liderazgo' => 'Liderazgo',
            'competencia_cargo_autodirigido' => 'Autodirigido',
            'competencia_cargo_automotivado' => 'Automotivado',
            'competencia_cargo_autocontrolado' => 'Autocontrolado',
            'competencia_cargo_autoformacion' => 'Autoformación',
            'competencia_cargo_serviciocliente' => 'Serviciocliente',
            'contactos_relaciones_internas_contactos' => 'Descripción contacto',
            'contactos_relaciones_internas_con_quien' => '¿Con Quién?',
            'contactos_relaciones_internas_para_que' => '¿Para Que?',
            'contactos_relaciones_internas_frecuencia' => 'Frecuencia',
            'contactos_relaciones_externas_contactos' => 'Descripción contacto',
            'contactos_relaciones_externas_con_quien' => '¿Con Quién?',
            'contactos_relaciones_externas_para_que' => '¿Para Que?',
            'contactos_relaciones_externas_frecuencia' => 'Frecuencia',
            'condiciones_trabajo_condiciones_ambientales' => 'Condiciones Ambientales',
            'condiciones_trabajo_nivel_riesgo_ocupacional' => 'Nivel de Riesgo Ocupacional',
            'condiciones_trabajo_riesgos' => 'Riesgos',
            'responsabilidades_sgi' => 'Responsabilidades Sgi',
            'id_cargo_elaboracion' => 'Cargo Elaboró',
            'id_cargo_revision' => 'Cargo Revisó',
            'id_cargo_aprobacion' => 'Cargo Aprobó',
            'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampoCargos()
    {
        return $this->hasMany(CampoCargo::className(), ['id_cargo' => 'id_cargo']);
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
    public function getCargoPadre()
    {
        return $this->hasOne(Cargo::className(), ['id_cargo' => 'cargo_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargo::className(), ['cargo_padre_id' => 'id_cargo']);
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
    public function getClasConfRrhhCargos()
    {
        return $this->hasMany(ClasConfRrhhCargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPruebaCargos()
    {
        return $this->hasMany(DefinicionPruebaCargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoCargos()
    {
        return $this->hasMany(EmpleadoCargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('empleado_cargo', ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHistorialBonoCargos()
    {
        return $this->hasMany(HistorialBonoCargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricaCargos()
    {
        return $this->hasMany(TareaTeoricaCargo::className(), ['id_cargo' => 'id_cargo']);
    }
}