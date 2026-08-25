<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cau_bas_inv_acc_inc".
 *
 * @property int $id_cau_bas_inv_acc_inc
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_causa_basica
 * @property int $id_investigacion_accidente_incidente
 *
 * @property CausaBasica $causaBasica
 * @property InvestigacionAccidenteIncidente $investigacionAccidenteIncidente
 */
class CauBasInvAccInc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cau_bas_inv_acc_inc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_causa_basica', 'id_investigacion_accidente_incidente'], 'required'],
            [['usuario_id', 'activate', 'id_causa_basica', 'id_investigacion_accidente_incidente'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
            [['id_investigacion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => InvestigacionAccidenteIncidente::className(), 'targetAttribute' => ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cau_bas_inv_acc_inc' => 'Id Cau Bas Inv Acc Inc',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_causa_basica' => 'Id Causa Basica',
            'id_investigacion_accidente_incidente' => 'Id Investigacion Accidente Incidente',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaBasica()
    {
        return $this->hasOne(CausaBasica::className(), ['id_causa_basica' => 'id_causa_basica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvestigacionAccidenteIncidente()
    {
        return $this->hasOne(InvestigacionAccidenteIncidente::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }
}
