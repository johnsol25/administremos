<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ubicacion".
 *
 * @property int $id_ubicacion
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $orden
 * @property int $id_empresa
 * @property int $ubicacion_padre_id
 * @property int $activate
 *
 * @property EstructuraArbol $estructuraArbol
 */
class Ubicacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ubicacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'orden', 'id_empresa'], 'required'],
            [['descripcion'], 'string'],
            [['usuario_id', 'activate', 'orden', 'id_empresa', 'ubicacion_padre_id'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 8],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_ubicacion' => 'Id Ubicacion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creación',
            'id_empresa' => 'Id Empresa',
            'ubicacion_padre_id' => 'Centro costo Padre',
            'orden' => 'Orden',
            'activate' => 'Estado',
        ];
    }
}
