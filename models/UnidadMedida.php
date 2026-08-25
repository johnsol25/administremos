<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sistema_medida".
 *
 * @property int $id_sistema_medida
 * @property string $codigo
 * @property string $nombre
 * @property string $tipo
 * @property int $sistema_medida_padre_id
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Parte[] $partes
 * @property Parte[] $partes0
 */
class UnidadMedida extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sistema_medida';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'tipo', 'id_empresa', 'usuario_id', 'activate', 'sistema_medida_padre_id'], 'required'],
            [['sistema_medida_padre_id', 'id_empresa', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 50],
            [['tipo'], 'string', 'max' => 1],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_sistema_medida' => 'Id Sistema Medida',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'tipo' => 'Tipo',
            'sistema_medida_padre_id' => 'Grupo Medida',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['unidad_medida_compra_id' => 'id_sistema_medida']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes0()
    {
        return $this->hasMany(Parte::className(), ['unidad_medida_adicional_id' => 'id_sistema_medida']);
    }
}
