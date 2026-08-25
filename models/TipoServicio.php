<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_servicio".
 *
 * @property int $id_tipo_servicio
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 */
class TipoServicio extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_servicio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_servicio' => 'Id Tipo Servicio',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }
}
