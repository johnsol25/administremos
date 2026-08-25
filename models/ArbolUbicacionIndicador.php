<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "arbol_ubicacion_indicador".
 *
 * @property int $id_arbol_ubicacion_indicador
 * @property string $nombre
 * @property string $descripcion
 * @property int $arbol_ubicacion_indicador_padre_id
 * @property string $imagen
 * @property int $orden
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $default_system
 *
 * @property ArbolUbicacionIndicador $arbolUbicacionIndicadorPadre
 * @property ArbolUbicacionIndicador[] $arbolUbicacionIndicadors
 */
class ArbolUbicacionIndicador extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'arbol_ubicacion_indicador';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'orden', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['descripcion'], 'string'],
            [['arbol_ubicacion_indicador_padre_id', 'orden', 'usuario_id', 'activate', 'id_empresa', 'default_system'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre', 'imagen'], 'string', 'max' => 255],
            [['arbol_ubicacion_indicador_padre_id'], 'exist', 'skipOnError' => true, 'targetClass' => ArbolUbicacionIndicador::className(), 'targetAttribute' => ['arbol_ubicacion_indicador_padre_id' => 'id_arbol_ubicacion_indicador']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_arbol_ubicacion_indicador' => 'Id Arbol Ubicacion Indicador',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'arbol_ubicacion_indicador_padre_id' => 'Arbol Ubicacion Indicador Padre ID',
            'imagen' => 'Imagen',
            'orden' => 'Orden',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
            'default_system' => 'Default System',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArbolUbicacionIndicadorPadre()
    {
        return $this->hasOne(ArbolUbicacionIndicador::className(), ['id_arbol_ubicacion_indicador' => 'arbol_ubicacion_indicador_padre_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArbolUbicacionIndicadors()
    {
        return $this->hasMany(ArbolUbicacionIndicador::className(), ['arbol_ubicacion_indicador_padre_id' => 'id_arbol_ubicacion_indicador']);
    }
}
