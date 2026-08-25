<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sintoma_area".
 *
 * @property int $id_sintoma_area
 * @property int $id_sintoma
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Area $area
 * @property Sintoma $sintoma
 */
class SintomaArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sintoma_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_sintoma', 'id_area', 'usuario_id', 'activate'], 'required'],
            [['id_sintoma', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_sintoma'], 'exist', 'skipOnError' => true, 'targetClass' => Sintoma::className(), 'targetAttribute' => ['id_sintoma' => 'id_sintoma']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_sintoma_area' => 'Id Sintoma Area',
            'id_sintoma' => 'Id Sintoma',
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
    public function getSintoma()
    {
        return $this->hasOne(Sintoma::className(), ['id_sintoma' => 'id_sintoma']);
    }
}
