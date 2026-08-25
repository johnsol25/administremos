<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_alistamiento_campo".
 *
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_campo
 * @property int $id_tipo_alistamiento
 *
 * @property Campo $campo
 * @property TipoAlistamiento $tipoAlistamiento
 */
class TipoAlistamientoCampo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_alistamiento_campo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['usuario_id', 'activate', 'id_campo', 'id_tipo_alistamiento'], 'required'],
            [['usuario_id', 'activate', 'id_campo', 'id_tipo_alistamiento'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_campo', 'id_tipo_alistamiento'], 'unique', 'targetAttribute' => ['id_campo', 'id_tipo_alistamiento']],
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['id_tipo_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAlistamiento::className(), 'targetAttribute' => ['id_tipo_alistamiento' => 'id_tipo_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_campo' => 'Id Campo',
            'id_tipo_alistamiento' => 'Id Tipo Alistamiento',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampo()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamiento()
    {
        return $this->hasOne(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }
}
