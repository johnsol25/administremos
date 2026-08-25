<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "requisito_almacenamiento".
 *
 * @property int $id_requisito_almacenamiento
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property ParteMarcaRequisitoAlmacenamiento[] $parteMarcaRequisitoAlmacenamientos
 */
class RequisitoAlmacenamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'requisito_almacenamiento';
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
            'id_requisito_almacenamiento' => 'Id Requisito Almacenamiento',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaRequisitoAlmacenamientos()
    {
        return $this->hasMany(ParteMarcaRequisitoAlmacenamiento::className(), ['id_requisito_almacenamiento' => 'id_requisito_almacenamiento']);
    }
}
