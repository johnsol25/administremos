<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "nivel_cargo".
 *
 * @property int $id_nivel_cargo
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 */
class NivelCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'nivel_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['ponderacion', 'usuario_id', 'activate'], 'integer'],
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
            'id_nivel_cargo' => 'Id Nivel Cargo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }
}
