<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_fuec".
 *
 * @property int $id_historial_fuec
 * @property int $id_fuec
 * @property string $codigo_html_fuec
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Fuec $fuec
 */
class HistorialFuec extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_fuec';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_fuec', 'codigo_html_fuec', 'usuario_id', 'activate'], 'required'],
            [['id_fuec', 'usuario_id', 'activate'], 'integer'],
            [['codigo_html_fuec'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_fuec'], 'exist', 'skipOnError' => true, 'targetClass' => Fuec::className(), 'targetAttribute' => ['id_fuec' => 'id_fuec']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_historial_fuec' => 'Id Historial Fuec',
            'id_fuec' => 'Id Fuec',
            'codigo_html_fuec' => 'Codigo Html Fuec',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFuec()
    {
        return $this->hasOne(Fuec::className(), ['id_fuec' => 'id_fuec']);
    }
}
