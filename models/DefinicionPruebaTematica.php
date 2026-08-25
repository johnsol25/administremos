<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "definicion_prueba_tematica".
 *
 * @property int $id_definicion_prueba_tematica
 * @property int $id_definicion_prueba
 * @property int $id_tematica
 * @property int $peso_tematica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property DefinicionPrueba $definicionPrueba
 * @property Tematica $tematica
 */
class DefinicionPruebaTematica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'definicion_prueba_tematica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_definicion_prueba', 'id_tematica', 'peso_tematica', 'usuario_id', 'activate'], 'required'],
            [['id_definicion_prueba', 'id_tematica', 'peso_tematica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_definicion_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => DefinicionPrueba::className(), 'targetAttribute' => ['id_definicion_prueba' => 'id_definicion_prueba']],
            [['id_tematica'], 'exist', 'skipOnError' => true, 'targetClass' => Tematica::className(), 'targetAttribute' => ['id_tematica' => 'id_tematica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_definicion_prueba_tematica' => 'Id Definicion Prueba Tematica',
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'id_tematica' => 'Id Tematica',
            'peso_tematica' => 'Peso Tematica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPrueba()
    {
        return $this->hasOne(DefinicionPrueba::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematica()
    {
        return $this->hasOne(Tematica::className(), ['id_tematica' => 'id_tematica']);
    }
}
