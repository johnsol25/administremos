<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "arbol_norma_iso".
 *
 * @property int $id_arbol_norma_iso
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $arbol_norma_iso_padre_id
 * @property string $link
 * @property int $orden
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $default_system
 *
 * @property Empresa $empresa
 */
class ArbolNormaIso extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'arbol_norma_iso';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'orden', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['descripcion'], 'string'],
            [['arbol_norma_iso_padre_id', 'orden', 'usuario_id', 'activate', 'id_empresa', 'default_system'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 10],
            [['nombre', 'link'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_arbol_norma_iso' => 'Id Arbol Norma Iso',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'arbol_norma_iso_padre_id' => 'Nodo Padre',
            'link' => 'Link',
            'orden' => 'Orden',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'default_system' => 'Default System',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
