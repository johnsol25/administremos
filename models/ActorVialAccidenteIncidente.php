<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "actor_vial_accidente_incidente".
 *
 * @property int $id_actor_vial_accidente_incidente
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_actor_vial
 * @property int $id_accidentes_incidentes
 *
 * @property ActorVial $actorVial
 * @property AccidentesIncidentes $accidentesIncidentes
 */
class ActorVialAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'actor_vial_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'id_actor_vial', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_actor_vial', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_actor_vial'], 'exist', 'skipOnError' => true, 'targetClass' => ActorVial::className(), 'targetAttribute' => ['id_actor_vial' => 'id_actor_vial']],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_actor_vial_accidente_incidente' => 'Id Actor Vial Accidente Incidente',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_actor_vial' => 'Id Actor Vial',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActorVial()
    {
        return $this->hasOne(ActorVial::className(), ['id_actor_vial' => 'id_actor_vial']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }
}
