<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clasificacion_confiabilidad_rrhh".
 *
 * @property int $id_clas_conf_rrhh
 * @property string $codigo
 * @property string $descripcion
 * @property int $clas_resu_espe_id
 * @property int $clas_etap_comp_id
 * @property int $id_area
 * @property int $tematica
 * @property int $sistema_medida_id
 * @property string $calificacion
 * @property int $puntos_perdidos
 * @property string $explicacion_calificacion
 * @property string $fuente_informacion
 * @property string $responsable_id
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $id_empresa
 * @property int $activate
 * @property int $impacto_desempeno 0 si no impacta en % desempeno, 1 si impacta en el % desempeno
 *
 * @property ClasConfRrhhCargo[] $clasConfRrhhCargos
 * @property Cargo[] $cargos
 * @property ClasificacionEtapaCompetencia $clasEtapComp
 * @property ClasificacionResultadoEsperado $clasResuEspe
 * @property SistemaMedida $sistemaMedida
 * @property Area $area
 * @property Novedad[] $novedads
 */
class ClasificacionConfiabilidadRrhh extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clasificacion_confiabilidad_rrhh';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['activate','codigo', 'descripcion', 'clas_resu_espe_id', 'clas_etap_comp_id', 'tematica', 'sistema_medida_id', 'calificacion', 'puntos_perdidos', 'usuario_id', 'id_area', 'id_empresa'], 'required'],
            [['descripcion', 'explicacion_calificacion', 'fuente_informacion'], 'string'],
            [['clas_resu_espe_id', 'clas_etap_comp_id', 'tematica', 'sistema_medida_id', 'usuario_id', 'activate','id_categoria', 'id_empresa','impacto_desempeno'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['puntos_perdidos'], 'number','min' => 0, 'max' => 10000000], 
            [['codigo'], 'string', 'max' => 6],
            [['calificacion', 'responsable_id'], 'string', 'max' => 50],
            [['clas_etap_comp_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClasificacionEtapaCompetencia::className(), 'targetAttribute' => ['clas_etap_comp_id' => 'id_clas_etap_comp']],
            [['clas_resu_espe_id'], 'exist', 'skipOnError' => true, 'targetClass' => ClasificacionResultadoEsperado::className(), 'targetAttribute' => ['clas_resu_espe_id' => 'id_clas_resu_espe']],
            [['sistema_medida_id'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['sistema_medida_id' => 'id_sistema_medida']],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_clas_conf_rrhh' => 'ID Calificación confiabilidad',
            'codigo' => 'Código',
            'descripcion' => 'Descripción',
            'clas_resu_espe_id' => 'Clas. Resultado esperado',
            'clas_etap_comp_id' => 'Clas. Etapa competencia',
            'tematica' => 'Agrupador Factores Calificación Confiabilidad',
            'sistema_medida_id' => 'Unidad Medida',
            'calificacion' => 'Intervalo Calificación',
            'puntos_perdidos' => 'Valor desincentivo',
            'explicacion_calificacion' => 'Explicación Calificación',
            'fuente_informacion' => 'Fuente Información',
            'responsable_id' => 'Responsable calificación bono',
            'usuario_id' => 'Usuario creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_categoria' => 'Categoría',
            'id_area' => 'Área',
            'id_empresa' => 'Id Empresa',
            'impacto_desempeno' => 'Impacto desempeño',
            
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasConfRrhhCargos()
    {
        return $this->hasMany(ClasConfRrhhCargo::className(), ['id_clas_conf_rrhh' => 'id_clas_conf_rrhh']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargo::className(), ['id_cargo' => 'id_cargo'])->viaTable('clas_conf_rrhh_cargo', ['id_clas_conf_rrhh' => 'id_clas_conf_rrhh']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasEtapComp()
    {
        return $this->hasOne(ClasificacionEtapaCompetencia::className(), ['id_clas_etap_comp' => 'clas_etap_comp_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasResuEspe()
    {
        return $this->hasOne(ClasificacionResultadoEsperado::className(), ['id_clas_resu_espe' => 'clas_resu_espe_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSistemaMedida()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'sistema_medida_id']);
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
    public function getNovedads()
    {
        return $this->hasMany(Novedad::className(), ['clas_conf_rrhh_id' => 'id_clas_conf_rrhh']);
    }
}
