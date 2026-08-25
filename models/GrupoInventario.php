<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "grupo_inventario".
 *
 * @property int $id_grupo_inventario
 * @property string $codigo
 * @property string $nombre
 * @property int $grupo_inventario_padre_id
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property GrupoInventario $grupoInventarioPadre
 * @property GrupoInventario[] $grupoInventarios
 * @property Parte[] $partes
 */
class GrupoInventario extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'grupo_inventario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'id_empresa', 'usuario_id', 'activate', 'nombre'], 'required'],
            [['grupo_inventario_padre_id', 'id_empresa', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['grupo_inventario_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => GrupoInventario::className(), 'targetAttribute' => ['grupo_inventario_padre_id' => 'id_grupo_inventario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_grupo_inventario' => 'Id Grupo Inventario',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'grupo_inventario_padre_id' => 'Grupo Inventario Padre ID',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoInventarioPadre()
    {
        return $this->hasOne(GrupoInventario::className(), ['id_grupo_inventario' => 'grupo_inventario_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoInventarios()
    {
        return $this->hasMany(GrupoInventario::className(), ['grupo_inventario_padre_id' => 'id_grupo_inventario']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['grupo_inventario_id' => 'id_grupo_inventario']);
    }
}
