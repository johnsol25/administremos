<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lesion_acc_inc_lesionado_ac_inc".
 *
 * @property int $id_lesion_acc_inc_lesionado_ac_inc
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_lesionado_accidente_incidente
 * @property int $id_lesion_accidente_incidente
 *
 * @property LesionAccidenteIncidente $lesionAccidenteIncidente
 * @property LesionadoAccidenteIncidente $lesionadoAccidenteIncidente
 */
class LesionAccIncLesionadoAcInc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lesion_acc_inc_lesionado_ac_inc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'id_lesionado_accidente_incidente', 'id_lesion_accidente_incidente'], 'required'],
            [['usuario_id', 'activate', 'id_lesionado_accidente_incidente', 'id_lesion_accidente_incidente'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_lesion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => LesionAccidenteIncidente::className(), 'targetAttribute' => ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']],
            [['id_lesionado_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => LesionadoAccidenteIncidente::className(), 'targetAttribute' => ['id_lesionado_accidente_incidente' => 'id_lesionado_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_lesion_acc_inc_lesionado_ac_inc' => 'Id Lesion Acc Inc Lesionado Ac Inc',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_lesionado_accidente_incidente' => 'Id Lesionado Accidente Incidente',
            'id_lesion_accidente_incidente' => 'Id Lesion Accidente Incidente',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionAccidenteIncidente()
    {
        return $this->hasOne(LesionAccidenteIncidente::className(), ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionadoAccidenteIncidente()
    {
        return $this->hasOne(LesionadoAccidenteIncidente::className(), ['id_lesionado_accidente_incidente' => 'id_lesionado_accidente_incidente']);
    }
}
