<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "efe_acc_inc_acc_inc".
 *
 * @property int $id_efecto_accidente_incidente_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_efecto_accidente_incidente
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property EfectoAccidenteIncidente $efectoAccidenteIncidente
 */
class EfeAccIncAccInc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'efe_acc_inc_acc_inc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_efecto_accidente_incidente', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_efecto_accidente_incidente', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_efecto_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => EfectoAccidenteIncidente::className(), 'targetAttribute' => ['id_efecto_accidente_incidente' => 'id_efecto_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_efecto_accidente_incidente_accidente_incidente' => 'Id Efecto Accidente Incidente Accidente Incidente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_efecto_accidente_incidente' => 'Id Efecto Accidente Incidente',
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
    public function getEfectoAccidenteIncidente()
    {
        return $this->hasOne(EfectoAccidenteIncidente::className(), ['id_efecto_accidente_incidente' => 'id_efecto_accidente_incidente']);
    }
}
