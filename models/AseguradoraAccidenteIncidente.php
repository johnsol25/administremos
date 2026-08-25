<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "aseguradora_accidente_incidente".
 *
 * @property int $id_aseguradora_accidente_incidente
 * @property string $fecha_reporte
 * @property string $valor_reclamacion
 * @property int $id_proveedor
 * @property string $valor_recobro
 * @property string $valor_deducible
 * @property int $id_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 */
class AseguradoraAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'aseguradora_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_reporte', 'fecha_creacion'], 'safe'],
            [['valor_reclamacion', 'valor_recobro', 'valor_deducible'], 'number'],
            [['id_proveedor', 'id_accidentes_incidentes', 'usuario_id'], 'required'],
            [['id_proveedor', 'id_accidentes_incidentes', 'usuario_id', 'activate'], 'integer'],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_aseguradora_accidente_incidente' => 'Id Aseguradora Accidente Incidente',
            'fecha_reporte' => 'Fecha Reporte',
            'valor_reclamacion' => 'Valor Reclamacion',
            'id_proveedor' => 'Id Proveedor',
            'valor_recobro' => 'Valor Recobro',
            'valor_deducible' => 'Valor Deducible',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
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
