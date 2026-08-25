<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "material_fabricacion".
 *
 * @property int $id_material_fabricacion
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property ParteMarcaMaterialFabricacion[] $parteMarcaMaterialFabricacions
 * @property ParteMarca[] $parteMarcas
 */
class MaterialFabricacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'material_fabricacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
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
            'id_material_fabricacion' => 'Id Material Fabricacion',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaMaterialFabricacions()
    {
        return $this->hasMany(ParteMarcaMaterialFabricacion::className(), ['id_material_fabricacion' => 'id_material_fabricacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcas()
    {
        return $this->hasMany(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca'])->viaTable('parte_marca_material_fabricacion', ['id_material_fabricacion' => 'id_material_fabricacion']);
    }
}
