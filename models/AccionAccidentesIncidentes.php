<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "accion_accidentes_incidentes".
 *
 * @property int $id_accion_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 * @property int $id_accion
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property Accion $accion
 */
class AccionAccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accion_accidentes_incidentes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_accidentes_incidentes', 'id_accion'], 'required'],
            [['usuario_id', 'activate', 'id_accidentes_incidentes', 'id_accion'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_accion'], 'exist', 'skipOnError' => true, 'targetClass' => Accion::className(), 'targetAttribute' => ['id_accion' => 'id_accion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_accion_accidentes_incidentes' => 'Id Accion Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'id_accion' => 'Id Accion',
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
    public function getAccion()
    {
        return $this->hasOne(Accion::className(), ['id_accion' => 'id_accion']);
    }
}
