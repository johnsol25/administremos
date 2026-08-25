<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "modo_deteccion_area".
 *
 * @property int $id_modo_deteccion_area
 * @property int $id_modo_deteccion
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Area $area
 * @property ModoDeteccion $modoDeteccion
 */
class ModoDeteccionArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'modo_deteccion_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_modo_deteccion', 'id_area', 'usuario_id', 'activate'], 'required'],
            [['id_modo_deteccion', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_modo_deteccion'], 'exist', 'skipOnError' => true, 'targetClass' => ModoDeteccion::className(), 'targetAttribute' => ['id_modo_deteccion' => 'id_modo_deteccion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_modo_deteccion_area' => 'Id Modo Deteccion Area',
            'id_modo_deteccion' => 'Id Modo Deteccion',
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
    public function getModoDeteccion()
    {
        return $this->hasOne(ModoDeteccion::className(), ['id_modo_deteccion' => 'id_modo_deteccion']);
    }
}
