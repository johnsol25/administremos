<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "afec_ser_ope_acc_inc_acc_inc".
 *
 * @property int $id_afec_ser_ope_acc_inc_acc_inc
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_afectacion_servicio_operacion_accidente_incidente
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property AfectacionServicioOperacionAccidenteIncidente $afectacionServicioOperacionAccidenteIncidente
 */
class AfecSerOpeAccIncAccInc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'afec_ser_ope_acc_inc_acc_inc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_afectacion_servicio_operacion_accidente_incidente', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_afectacion_servicio_operacion_accidente_incidente', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_afectacion_servicio_operacion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => AfectacionServicioOperacionAccidenteIncidente::className(), 'targetAttribute' => ['id_afectacion_servicio_operacion_accidente_incidente' => 'id_afectacion_servicio_operacion_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_afec_ser_ope_acc_inc_acc_inc' => 'Id Afec Ser Ope Acc Inc Acc Inc',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_afectacion_servicio_operacion_accidente_incidente' => 'Id Afectacion Servicio Operacion Accidente Incidente',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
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
    public function getAfectacionServicioOperacionAccidenteIncidente()
    {
        return $this->hasOne(AfectacionServicioOperacionAccidenteIncidente::className(), ['id_afectacion_servicio_operacion_accidente_incidente' => 'id_afectacion_servicio_operacion_accidente_incidente']);
    }
}
