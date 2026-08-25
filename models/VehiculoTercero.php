<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "vehiculo_tercero".
 *
 * @property int $id_vehiculo_tercero
 * @property string $marca
 * @property string $placa
 * @property string $nombre_aseguradora
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 */
class VehiculoTercero extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vehiculo_tercero';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['marca', 'placa', 'nombre_aseguradora', 'usuario_id', 'id_accidentes_incidentes'], 'required'],
            [['usuario_id', 'activate', 'id_accidentes_incidentes'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['marca'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['nombre_aseguradora'], 'string', 'max' => 255],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_vehiculo_tercero' => 'Id Vehiculo Tercero',
            'marca' => 'Marca',
            'placa' => 'Placa',
            'nombre_aseguradora' => 'Nombre Aseguradora',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
}
