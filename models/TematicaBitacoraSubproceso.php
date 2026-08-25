<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tematica_bitacora_subproceso".
 *
 * @property int $id_tematica_bitacora_subproceso
 * @property int $id_tematica_bitacora
 * @property int $id_subproceso
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Subproceso $subproceso
 * @property TematicaBitacora $tematicaBitacora
 */
class TematicaBitacoraSubproceso extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tematica_bitacora_subproceso';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tematica_bitacora', 'id_subproceso', 'usuario_id', 'activate'], 'required'],
            [['id_tematica_bitacora', 'id_subproceso', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_subproceso'], 'exist', 'skipOnError' => true, 'targetClass' => Subproceso::className(), 'targetAttribute' => ['id_subproceso' => 'id_subproceso']],
            [['id_tematica_bitacora'], 'exist', 'skipOnError' => true, 'targetClass' => TematicaBitacora::className(), 'targetAttribute' => ['id_tematica_bitacora' => 'id_tematica_bitacora']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tematica_bitacora_subproceso' => 'Id Tematica Bitacora Subproceso',
            'id_tematica_bitacora' => 'Id Tematica Bitacora',
            'id_subproceso' => 'Id Subproceso',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubproceso()
    {
        return $this->hasOne(Subproceso::className(), ['id_subproceso' => 'id_subproceso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTematicaBitacora()
    {
        return $this->hasOne(TematicaBitacora::className(), ['id_tematica_bitacora' => 'id_tematica_bitacora']);
    }
}
