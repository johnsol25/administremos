<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "intervencion_accidente_incidente_accidente_incidente".
 *
 * @property int $id_intervencion_accidente_incidente_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_intervencion_accidente_incidente
 * @property int $id_accidentes_incidentes
 *
 * @property IntervencionAccidenteIncidente $intervencionAccidenteIncidente
 * @property AccidentesIncidentes $accidentesIncidentes
 */
class IntervencionAccidenteIncidenteAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'intervencion_accidente_incidente_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_intervencion_accidente_incidente', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_intervencion_accidente_incidente', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_intervencion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => IntervencionAccidenteIncidente::className(), 'targetAttribute' => ['id_intervencion_accidente_incidente' => 'id_intervencion_accidente_incidente']],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_intervencion_accidente_incidente_accidente_incidente' => 'Id Intervencion Accidente Incidente Accidente Incidente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_intervencion_accidente_incidente' => 'Id Intervencion Accidente Incidente',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIntervencionAccidenteIncidente()
    {
        return $this->hasOne(IntervencionAccidenteIncidente::className(), ['id_intervencion_accidente_incidente' => 'id_intervencion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }
}
