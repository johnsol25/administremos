<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cau_inm_acc_inc".
 *
 * @property int $id_cau_inm_acc_inc
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_causa_inmediata
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property CausaInmediata $causaInmediata
 */
class CauInmAccInc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cau_inm_acc_inc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_causa_inmediata', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_causa_inmediata', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_causa_inmediata'], 'exist', 'skipOnError' => true, 'targetClass' => CausaInmediata::className(), 'targetAttribute' => ['id_causa_inmediata' => 'id_causa_inmediata']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cau_inm_acc_inc' => 'Id Cau Inm Acc Inc',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_causa_inmediata' => 'Id Causa Inmediata',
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
    public function getCausaInmediata()
    {
        return $this->hasOne(CausaInmediata::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }
}
