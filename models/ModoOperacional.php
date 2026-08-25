<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "modo_operacional".
 *
 * @property int $id_modo_operacional
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo[] $activos
 */
class ModoOperacional extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'modo_operacional';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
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
            'id_modo_operacional' => 'Id Modo Operacional',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivos()
    {
        return $this->hasMany(Activo::className(), ['id_modo_operacional' => 'id_modo_operacional']);
    }
}
