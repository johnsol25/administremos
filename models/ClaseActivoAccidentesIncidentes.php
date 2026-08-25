<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clase_activo_accidentes_incidentes".
 *
 * @property int $id_clase_activo_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_clase_activo
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property ClaseActivo $claseActivo
 */
class ClaseActivoAccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clase_activo_accidentes_incidentes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_clase_activo', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_clase_activo', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_clase_activo'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseActivo::className(), 'targetAttribute' => ['id_clase_activo' => 'id_clase_activo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_clase_activo_accidentes_incidentes' => 'Id Clase Activo Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_clase_activo' => 'Id Clase Activo',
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
    public function getClaseActivo()
    {
        return $this->hasOne(ClaseActivo::className(), ['id_clase_activo' => 'id_clase_activo']);
    }
}
