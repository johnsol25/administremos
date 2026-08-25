<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pais".
 *
 * @property int $id_pais
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_continente
 * @property int $id_empresa
 *
 * @property Departamento[] $departamentos
 * @property Continente $continente
 */
class Pais extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pais';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'id_continente'], 'required'],
            [['usuario_id', 'activate', 'id_continente', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_continente'], 'exist', 'skipOnError' => true, 'targetClass' => Continente::className(), 'targetAttribute' => ['id_continente' => 'id_continente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_pais' => 'Id Pais',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creación',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_continente' => 'Continente',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDepartamentos()
    {
        return $this->hasMany(Departamento::className(), ['id_pais' => 'id_pais']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContinente()
    {
        return $this->hasOne(Continente::className(), ['id_continente' => 'id_continente']);
    }
}
