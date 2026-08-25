<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_activo".
 *
 * @property int $id_tipo_activo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $clasificacion
 */
class TipoActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'clasificacion'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['clasificacion'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_activo' => 'Id Tipo Activo',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'clasificacion' => 'Clasificación',
        ];
    }
}
