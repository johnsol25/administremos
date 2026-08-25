<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "danos_tercero_accidentes_incidentes".
 *
 * @property int $id_danos_tercero_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tercero_accidentes_incidentes
 * @property int $id_zona_maquina
 *
 * @property TerceroAccidentesIncidentes $terceroAccidentesIncidentes
 */
class DanosTerceroAccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'danos_tercero_accidentes_incidentes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'id_tercero_accidentes_incidentes', 'id_zona_maquina'], 'required'],
            [['usuario_id', 'activate', 'id_tercero_accidentes_incidentes', 'id_zona_maquina'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tercero_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => TerceroAccidentesIncidentes::className(), 'targetAttribute' => ['id_tercero_accidentes_incidentes' => 'id_tercero_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_danos_tercero_accidentes_incidentes' => 'Id Danos Tercero Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_tercero_accidentes_incidentes' => 'Id Tercero Accidentes Incidentes',
            'id_zona_maquina' => 'Id Zona Maquina',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTerceroAccidentesIncidentes()
    {
        return $this->hasOne(TerceroAccidentesIncidentes::className(), ['id_tercero_accidentes_incidentes' => 'id_tercero_accidentes_incidentes']);
    }
}
