<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lesion_operador_accidente_incidente".
 *
 * @property int $id_lesion_operador_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 * @property int $id_empleado
 * @property int $id_lesion_accidente_incidente
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property LesionAccidenteIncidente $lesionAccidenteIncidente
 */
class LesionOperadorAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lesion_operador_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'id_accidentes_incidentes', 'id_empleado', 'id_lesion_accidente_incidente'], 'required'],
            [['usuario_id', 'activate', 'id_accidentes_incidentes', 'id_empleado', 'id_lesion_accidente_incidente'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_lesion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => LesionAccidenteIncidente::className(), 'targetAttribute' => ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_lesion_operador_accidente_incidente' => 'Id Lesion Operador Accidente Incidente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'id_empleado' => 'Id Empleado',
            'id_lesion_accidente_incidente' => 'Id Lesion Accidente Incidente',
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
    public function getLesionAccidenteIncidente()
    {
        return $this->hasOne(LesionAccidenteIncidente::className(), ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']);
    }
}
