<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_juridica_accidente_incidente".
 *
 * @property int $id_soporte_juridica_accidente_incidente
 * @property int $id_juridica_accidente_incidente
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property JuridicaAccidenteIncidente $juridicaAccidenteIncidente
 */
class SoporteJuridicaAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_juridica_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_juridica_accidente_incidente', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_juridica_accidente_incidente', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_juridica_accidente_incidente'], 'exist', 'skipOnError' => true, 'targetClass' => JuridicaAccidenteIncidente::className(), 'targetAttribute' => ['id_juridica_accidente_incidente' => 'id_juridica_accidente_incidente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_juridica_accidente_incidente' => 'Id Soporte Juridica Accidente Incidente',
            'id_juridica_accidente_incidente' => 'Id Juridica Accidente Incidente',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getJuridicaAccidenteIncidente()
    {
        return $this->hasOne(JuridicaAccidenteIncidente::className(), ['id_juridica_accidente_incidente' => 'id_juridica_accidente_incidente']);
    }
}
