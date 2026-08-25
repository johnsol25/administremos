<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clasificacion_abc".
 *
 * @property int $id_clasificacion_abc
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Parte[] $partes
 */
class ClasificacionAbc extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clasificacion_abc';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'ponderacion', 'activate', 'id_empresa'], 'integer'],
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
            'id_clasificacion_abc' => 'Id Clasificación ABC',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'ponderacion' => 'Ponderación(%)',
            'usuario_id' => 'Usuario creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['id_clasificacion_abc' => 'id_clasificacion_abc']);
    }
}
