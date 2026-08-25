<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "investigacion_accidente_incidente_acciones_correc_mejor".
 *
 * @property int $id_investigacion_accidente_incidente_acciones_correc_preven
 * @property int $id_investigacion_accidente_incidente
 * @property int $id_accion_correctiva
 * @property int $id_accion_mejora
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property AccionCorrectiva $accionCorrectiva
 * @property AccionMejora $accionMejora
 * @property InvestigacionAccidenteIncidente $investigacionAccidenteIncidente
 */
class InvestigacionAccidenteIncidenteAccionesCorrecMejor extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'investigacion_accidente_incidente_acciones_correc_mejor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_investigacion_accidente_incidente', 'usuario_id', 'activate'], 'required'],
            [['id_investigacion_accidente_incidente', 'id_accion_correctiva', 'id_accion_mejora', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accion_correctiva'], 'exist', 'skipOnError' => true, 'targetClass' => AccionCorrectiva::className(), 'targetAttribute' => ['id_accion_correctiva' => 'id_accion_correctiva']],
            [['id_accion_mejora'], 'exist', 'skipOnError' => true, 'targetClass' => AccionMejora::className(), 'targetAttribute' => ['id_accion_mejora' => 'id_accion_mejora']],
            [['id_investigacion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => InvestigacionAccidenteIncidente::className(), 'targetAttribute' => ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_investigacion_accidente_incidente_acciones_correc_preven' => 'Id Investigacion Accidente Incidente Acciones Correc Preven',
            'id_investigacion_accidente_incidente' => 'Id Investigacion Accidente Incidente',
            'id_accion_correctiva' => 'Id Accion Correctiva',
            'id_accion_mejora' => 'Id Accion Mejora',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionCorrectiva()
    {
        return $this->hasOne(AccionCorrectiva::className(), ['id_accion_correctiva' => 'id_accion_correctiva']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionMejora()
    {
        return $this->hasOne(AccionMejora::className(), ['id_accion_mejora' => 'id_accion_mejora']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvestigacionAccidenteIncidente()
    {
        return $this->hasOne(InvestigacionAccidenteIncidente::className(), ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']);
    }
}
