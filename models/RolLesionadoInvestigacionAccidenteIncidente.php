<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rol_lesionado_investigacion_accidente_incidente".
 *
 * @property int $id_rol_lesionado_investigacion_accidente_incidente
 * @property int $id_rol_lesionado
 * @property int $id_investigacion_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property InvestigacionAccidenteIncidente $investigacionAccidenteIncidente
 * @property RolLesionado $rolLesionado
 */
class RolLesionadoInvestigacionAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rol_lesionado_investigacion_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_rol_lesionado', 'id_investigacion_accidente_incidente', 'usuario_id'], 'required'],
            [['id_rol_lesionado', 'id_investigacion_accidente_incidente', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_investigacion_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => InvestigacionAccidenteIncidente::className(), 'targetAttribute' => ['id_investigacion_accidente_incidente' => 'id_investigacion_accidente_incidente']],
            [['id_rol_lesionado'], 'exist', 'skipOnError' => true, 'targetClass' => RolLesionado::className(), 'targetAttribute' => ['id_rol_lesionado' => 'id_rol_lesionado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_rol_lesionado_investigacion_accidente_incidente' => 'Id Rol Lesionado Investigacion Accidente Incidente',
            'id_rol_lesionado' => 'Id Rol Lesionado',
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
    public function getRolLesionado()
    {
        return $this->hasOne(RolLesionado::className(), ['id_rol_lesionado' => 'id_rol_lesionado']);
    }
}
