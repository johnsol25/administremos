<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_investigacion_accidente_incidente".
 *
 * @property int $id_parte_investigacion_accidente_incidente
 * @property int $id_parte
 * @property int $id_investigacion_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property InvestigacionAccidenteIncidente $investigacionAccidenteIncidente
 * @property Parte $parte
 */
class ParteInvestigacionAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_investigacion_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'id_investigacion_accidente_incidente', 'usuario_id'], 'required'],
            [['id_parte', 'id_investigacion_accidente_incidente', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_investigacion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => InvestigacionAccidenteIncidente::className(), 'targetAttribute' => ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_investigacion_accidente_incidente' => 'Id Parte Investigacion Accidente Incidente',
            'id_parte' => 'Id Parte',
            'id_investigacion_accidente_incidente' => 'Id Investigacion Accidente Incidente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvestigacionAccidenteIncidente()
    {
        return $this->hasOne(InvestigacionAccidenteIncidente::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }
}
