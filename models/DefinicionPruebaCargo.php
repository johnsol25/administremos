<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "definicion_prueba_cargo".
 *
 * @property int $id_definicion_prueba_cargo
 * @property int $id_definicion_prueba
 * @property int $id_cargo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Cargo $cargo
 * @property DefinicionPrueba $definicionPrueba
 */
class DefinicionPruebaCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'definicion_prueba_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_definicion_prueba', 'id_cargo', 'usuario_id', 'activate'], 'required'],
            [['id_definicion_prueba', 'id_cargo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['id_cargo' => 'id_cargo']],
            [['id_definicion_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => DefinicionPrueba::className(), 'targetAttribute' => ['id_definicion_prueba' => 'id_definicion_prueba']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_definicion_prueba_cargo' => 'Id Definicion Prueba Cargo',
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'id_cargo' => 'Id Cargo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargo()
    {
        return $this->hasOne(Cargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPrueba()
    {
        return $this->hasOne(DefinicionPrueba::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }
}
