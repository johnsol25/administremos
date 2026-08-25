<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "accion_area".
 *
 * @property int $id_accion_area
 * @property int $id_accion
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Accion $accion
 * @property Area $area
 */
class AccionArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accion_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_accion', 'id_area', 'usuario_id', 'activate'], 'required'],
            [['id_accion', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_accion'], 'exist', 'skipOnError' => true, 'targetClass' => Accion::className(), 'targetAttribute' => ['id_accion' => 'id_accion']],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_accion_area' => 'Id Accion Area',
            'id_accion' => 'Id Accion',
            'id_area' => 'Id Area',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccion()
    {
        return $this->hasOne(Accion::className(), ['id_accion' => 'id_accion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }
}
