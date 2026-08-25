<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lugar_fabricacion_parte".
 *
 * @property int $id_lugar_fabricacion_parte
 * @property int $id_localidad
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_parte_marca
 */
class LugarFabricacionParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lugar_fabricacion_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_localidad', 'usuario_id', 'activate'], 'required'],
            [['id_localidad', 'usuario_id', 'activate', 'id_parte_marca'], 'integer'],
            [['fecha_creacion'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_lugar_fabricacion_parte' => 'Id Lugar Fabricacion Parte',
            'id_localidad' => 'Id Localidad',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_parte_marca' => 'Id Parte Marca',
        ];
    }
}
