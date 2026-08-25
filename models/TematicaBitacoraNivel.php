<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tematica_bitacora_nivel".
 *
 * @property int $id_tematica_bitacora_nivel
 * @property int $id_tematica_bitacora
 * @property int $nivel
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TematicaBitacora $tematicaBitacora
 */
class TematicaBitacoraNivel extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tematica_bitacora_nivel';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tematica_bitacora', 'nivel', 'usuario_id', 'activate'], 'required'],
            [['id_tematica_bitacora', 'nivel', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tematica_bitacora'], 'exist', 'skipOnError' => true, 'targetClass' => TematicaBitacora::className(), 'targetAttribute' => ['id_tematica_bitacora' => 'id_tematica_bitacora']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tematica_bitacora_nivel' => 'Id Tematica Bitacora Nivel',
            'id_tematica_bitacora' => 'Id Tematica Bitacora',
            'nivel' => 'Nivel',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacora()
    {
        return $this->hasOne(TematicaBitacora::className(), ['id_tematica_bitacora' => 'id_tematica_bitacora']);
    }
}
