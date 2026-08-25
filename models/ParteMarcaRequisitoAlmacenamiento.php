<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca_requisito_almacenamiento".
 *
 * @property int $id_requisito_almacenamiento
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_parte_marca
 *
 * @property ParteMarca $parteMarca
 * @property RequisitoAlmacenamiento $requisitoAlmacenamiento
 */
class ParteMarcaRequisitoAlmacenamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca_requisito_almacenamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_requisito_almacenamiento', 'usuario_id', 'id_parte_marca'], 'required'],
            [['id_requisito_almacenamiento', 'usuario_id', 'activate', 'id_parte_marca'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
            [['id_requisito_almacenamiento'], 'exist', 'skipOnError' => true, 'targetClass' => RequisitoAlmacenamiento::className(), 'targetAttribute' => ['id_requisito_almacenamiento' => 'id_requisito_almacenamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_requisito_almacenamiento' => 'Id Requisito Almacenamiento',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'id_parte_marca' => 'Id Parte Marca',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRequisitoAlmacenamiento()
    {
        return $this->hasOne(RequisitoAlmacenamiento::className(), ['id_requisito_almacenamiento' => 'id_requisito_almacenamiento']);
    }
}
