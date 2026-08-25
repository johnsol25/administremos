<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_inmediata_area".
 *
 * @property int $id_causa_inmediata_area
 * @property int $id_causa_inmediata
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Area $area
 * @property CausaInmediata $causaInmediata
 */
class CausaInmediataArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_inmediata_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_inmediata', 'id_area', 'usuario_id', 'activate'], 'required'],
            [['id_causa_inmediata', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_causa_inmediata'], 'exist', 'skipOnError' => true, 'targetClass' => CausaInmediata::className(), 'targetAttribute' => ['id_causa_inmediata' => 'id_causa_inmediata']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_inmediata_area' => 'Id Causa Inmediata Area',
            'id_causa_inmediata' => 'Id Causa Inmediata',
            'id_area' => 'Id Area',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediata()
    {
        return $this->hasOne(CausaInmediata::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }
}
