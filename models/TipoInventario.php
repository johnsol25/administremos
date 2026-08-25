<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_inventario".
 *
 * @property int $id_tipo_inventario
 * @property string $codigo
 * @property string $nombre
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 */
class TipoInventario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_inventario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'id_empresa', 'usuario_id', 'activate'], 'required'],
            [['id_empresa', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 10],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_inventario' => 'Id Tipo Inventario',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }
}
