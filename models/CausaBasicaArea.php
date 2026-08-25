<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_basica_area".
 *
 * @property int $id_causa_basica_area
 * @property int $id_causa_basica
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Area $area
 * @property CausaBasica $causaBasica
 */
class CausaBasicaArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_basica_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_causa_basica', 'id_area', 'usuario_id', 'activate'], 'required'],
            [['id_causa_basica', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_causa_basica'], 'exist', 'skipOnError' => true, 'targetClass' => CausaBasica::className(), 'targetAttribute' => ['id_causa_basica' => 'id_causa_basica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_basica_area' => 'Id Causa Basica Area',
            'id_causa_basica' => 'Id Causa Basica',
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
    public function getCausaBasica()
    {
        return $this->hasOne(CausaBasica::className(), ['id_causa_basica' => 'id_causa_basica']);
    }
}
