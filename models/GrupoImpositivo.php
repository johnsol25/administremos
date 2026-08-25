<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "grupo_impositivo".
 *
 * @property int $id_grupo_impositivo
 * @property string $codigo
 * @property string $nombre
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 */
class GrupoImpositivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'grupo_impositivo';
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
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_grupo_impositivo' => 'Id Grupo Impositivo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }
}
