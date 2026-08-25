<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cuenta_contable".
 *
 * @property int $id_cuenta_contable
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $orden
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $cuenta_contable_padre_id
 */
class CuentaContable extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cuenta_contable';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'orden', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['descripcion'], 'string'],
            [['orden', 'usuario_id', 'activate', 'cuenta_contable_padre_id', 'id_empresa'], 'integer'],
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
            'id_cuenta_contable' => 'Id Cuenta Contable',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'orden' => 'Orden',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'cuenta_contable_padre_id' => 'Cuenta Contable Padre',
        ];
    }
}
