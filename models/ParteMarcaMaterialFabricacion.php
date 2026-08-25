<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca_material_fabricacion".
 *
 * @property int $id_parte_marca
 * @property int $id_material_fabricacion
 * @property int $valor_porcentaje
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property MaterialFabricacion $materialFabricacion
 * @property ParteMarca $parteMarca
 */
class ParteMarcaMaterialFabricacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca_material_fabricacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte_marca', 'id_material_fabricacion', 'valor_porcentaje', 'usuario_id'], 'required'],
            [['id_parte_marca', 'id_material_fabricacion', 'valor_porcentaje', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_parte_marca', 'id_material_fabricacion'], 'unique', 'targetAttribute' => ['id_parte_marca', 'id_material_fabricacion']],
            [['id_material_fabricacion'], 'exist', 'skipOnError' => true, 'targetClass' => MaterialFabricacion::className(), 'targetAttribute' => ['id_material_fabricacion' => 'id_material_fabricacion']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_marca' => 'Id Parte Marca',
            'id_material_fabricacion' => 'Id Material Fabricacion',
            'valor_porcentaje' => 'Valor Porcentaje',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMaterialFabricacion()
    {
        return $this->hasOne(MaterialFabricacion::className(), ['id_material_fabricacion' => 'id_material_fabricacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }
}