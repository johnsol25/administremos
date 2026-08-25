<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "marca_activo".
 *
 * @property int $id_marca
 * @property int $id_activo
 * @property int $id_parte_marca
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo $activo
 * @property Marca $marca
 * @property ParteMarca $parteMarca
 */
class MarcaActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'marca_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_marca', 'id_activo', 'id_parte_marca', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_marca', 'id_activo', 'id_parte_marca', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_marca', 'id_activo', 'id_parte_marca', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_marca', 'id_activo', 'id_parte_marca', 'fecha_creacion', 'activate']],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_marca'], 'exist', 'skipOnError' => true, 'targetClass' => Marca::className(), 'targetAttribute' => ['id_marca' => 'id_marca']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_marca' => 'Id Marca',
            'id_activo' => 'Id Activo',
            'id_parte_marca' => 'Id Parte Marca',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMarca()
    {
        return $this->hasOne(Marca::className(), ['id_marca' => 'id_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }
}
