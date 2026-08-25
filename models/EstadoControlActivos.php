<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "estado_control_activos".
 *
 * @property int $id_estado_control_activos
 * @property string $codigo
 * @property string $nombre
 * @property int $uso
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $color
 */
class EstadoControlActivos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estado_control_activos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'uso', 'usuario_id', 'activate', 'color'], 'required'],
            [['uso', 'usuario_id', 'activate'], 'integer'],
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
            'id_estado_control_activos' => 'Id Estado Control Activos',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'uso' => 'Uso',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }
}
