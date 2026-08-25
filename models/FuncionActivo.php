<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "funcion_activo".
 *
 * @property int $id_funcion_activo
 * @property int $id_funcion
 * @property int $id_activo
 * @property string $descripcion
 * @property string $codigo
 * @property string $placa
 * @property string $fecha_creacion
 */
class FuncionActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'funcion_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_funcion', 'id_activo', 'descripcion'], 'required'],
            [['id_funcion', 'id_activo'], 'integer'],
            [['descripcion'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_funcion_activo' => 'Id Funcion Activo',
            'id_funcion' => 'Id Funcion',
            'id_activo' => 'Id Activo',
            'descripcion' => 'Descripcion',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'fecha_creacion' => 'Fecha Creacion',
        ];
    }
}
