<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "motivo_transaccion".
 *
 * @property int $id_motivo_transaccion
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property string $uso
 * @property int $default_system
 */
class MotivoTransaccion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'motivo_transaccion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'uso', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'default_system'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['descripcion'], 'string', 'max' => 50],
            [['uso'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_motivo_transaccion' => 'Id Motivo Transaccion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'uso' => 'Uso',
            'default_system' => 'Default System',
        ];
    }
}
