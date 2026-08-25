<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "investigacion_accidente_incidente".
 *
 * @property int $id_investigacion_accidente_incidente
 * @property string $observacion
 * @property string $fecha_inicio_reparacion_activo
 * @property string $fecha_fin_reparacion_activo
 * @property int $id_especificacion_disciplinaria
 * @property string $valor_reparacion_activo_empresa
 * @property int $tiempo_activo_sin_operar
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 *
 * @property CauBasInvAccInc[] $cauBasInvAccIncs
 * @property CauInmInvAccInc[] $cauInmInvAccIncs
 * @property InvAccIncEspDis[] $invAccIncEspDis
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property InvestigacionAccidenteIncidenteAccionesCorrecMejor[] $investigacionAccidenteIncidenteAccionesCorrecMejors
 * @property ParteInvestigacionAccidenteIncidente[] $parteInvestigacionAccidenteIncidentes
 * @property RolLesionadoInvestigacionAccidenteIncidente[] $rolLesionadoInvestigacionAccidenteIncidentes
 */
class InvestigacionAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'investigacion_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['observacion', 'usuario_id', 'activate', 'id_accidentes_incidentes'], 'required'],
            [['observacion'], 'string'],
            [['fecha_inicio_reparacion_activo', 'fecha_fin_reparacion_activo', 'fecha_creacion'], 'safe'],
            [['id_especificacion_disciplinaria', 'tiempo_activo_sin_operar', 'usuario_id', 'activate', 'id_accidentes_incidentes'], 'integer'],
            [['valor_reparacion_activo_empresa'], 'number'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_investigacion_accidente_incidente' => 'Id Investigacion Accidente Incidente',
            'observacion' => 'Observacion',
            'fecha_inicio_reparacion_activo' => 'Fecha Inicio Reparacion Activo',
            'fecha_fin_reparacion_activo' => 'Fecha Fin Reparacion Activo',
            'id_especificacion_disciplinaria' => 'Id Especificacion Disciplinaria',
            'valor_reparacion_activo_empresa' => 'Valor Reparacion Activo Empresa',
            'tiempo_activo_sin_operar' => 'Tiempo Activo Sin Operar',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauBasInvAccIncs()
    {
        return $this->hasMany(CauBasInvAccInc::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauInmInvAccIncs()
    {
        return $this->hasMany(CauInmInvAccInc::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvAccIncEspDis()
    {
        return $this->hasMany(InvAccIncEspDis::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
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
    public function getInvestigacionAccidenteIncidenteAccionesCorrecMejors()
    {
        return $this->hasMany(InvestigacionAccidenteIncidenteAccionesCorrecMejor::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteInvestigacionAccidenteIncidentes()
    {
        return $this->hasMany(ParteInvestigacionAccidenteIncidente::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRolLesionadoInvestigacionAccidenteIncidentes()
    {
        return $this->hasMany(RolLesionadoInvestigacionAccidenteIncidente::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }
}
