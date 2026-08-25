<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_alistamiento".
 *
 * @property int $id_soporte_alistamiento
 * @property int $id_alistamiento
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Alistamiento $alistamiento
 */
class SoporteAlistamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_alistamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alistamiento', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_alistamiento', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => Alistamiento::className(), 'targetAttribute' => ['id_alistamiento' => 'id_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_alistamiento' => 'Id Soporte Alistamiento',
            'id_alistamiento' => 'Id Alistamiento',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamiento()
    {
        return $this->hasOne(Alistamiento::className(), ['id_alistamiento' => 'id_alistamiento']);
    }
}
