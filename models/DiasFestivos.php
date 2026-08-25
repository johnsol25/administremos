<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "dias_festivos".
 *
 * @property int $id_dia_festivo
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property string $fecha
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 */
class DiasFestivos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dias_festivos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'fecha', 'usuario_id', 'activate'], 'required'],
            [['descripcion'], 'string'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'fecha'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_dia_festivo' => 'Id Dia Festivo',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'fecha' => 'Fecha',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }
}
