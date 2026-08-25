<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "estructura_arbol".
 *
 * @property int $id_estructura_arbol
 * @property string $codigo
 * @property string $nombre
 * @property int $orden
 * @property string $icono
 * @property int $estructura_arbol_padre_id
 * @property int $clase_original_id
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_arbol
 * @property int $id_estructura_arbol_clon
 * @property int $temporal Campo para marcar como temporal la bodega que es creada desde el activo
 * @property int $id_estructura_activo estructura_arbol_padre_id para arbol de activos
 * @property int $orden_activo Orden para arbol de activos
 * @property string $cant_parte
 * @property string $ponderacion
 * @property int $default_system
 *
 * @property Bodega[] $bodegas
 * @property Arbol $arbol
 * @property EstructuraArbolActivo[] $estructuraArbolActivos
 * @property Parte[] $partes
 */
class EstructuraArbol extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estructura_arbol';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'orden', 'estructura_arbol_padre_id', 'clase_original_id', 'id_arbol', 'usuario_id'], 'required'],
            [['orden', 'estructura_arbol_padre_id', 'clase_original_id', 'id_arbol', 'id_estructura_arbol_clon', 'temporal', 'id_estructura_activo', 'orden_activo', 'default_system', 'usuario_id', 'activate'], 'integer'],
            [['cant_parte', 'ponderacion'], 'number'],
            [['taxonomia'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 20],
            [['nombre'], 'string', 'max' => 255],
            [['icono'], 'string', 'max' => 50],
            [['id_arbol'], 'exist', 'skipOnError' => true, 'targetClass' => Arbol::className(), 'targetAttribute' => ['id_arbol' => 'id_arbol']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_estructura_arbol' => 'Id Estructura Arbol',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'orden' => 'Orden',
            'icono' => 'Icono',
            'estructura_arbol_padre_id' => 'Estructura Arbol Padre ID',
            'clase_original_id' => 'Clase Original ID',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_arbol' => 'Id Arbol',
            'id_estructura_arbol_clon' => 'Id Estructura Arbol Clon',
            'temporal' => 'Campo para marcar como temporal la bodega que es creada desde el activo',
            'id_estructura_activo' => 'Id Estructura Activo',
            'orden_activo' => 'Orden Activo',
            'cant_parte' => 'Cant Parte',
            'ponderacion' => 'Ponderacion',
            'default_system' => 'Default System',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodegas()
    {
        return $this->hasMany(Bodega::className(), ['id_estructura_arbol' => 'id_estructura_arbol', 'id_arbol' => 'id_arbol']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArbol()
    {
        return $this->hasOne(Arbol::className(), ['id_arbol' => 'id_arbol']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstructuraArbolActivos()
    {
        return $this->hasMany(EstructuraArbolActivo::className(), ['id_estructura_arbol' => 'id_estructura_arbol', 'id_arbol' => 'id_arbol']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartes()
    {
        return $this->hasMany(Parte::className(), ['id_estructura_arbol' => 'id_estructura_arbol']);
    }
}
