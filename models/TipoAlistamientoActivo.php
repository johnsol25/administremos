<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_alistamiento_activo".
 *
 * @property int $id_tipo_alistamiento_activo
 * @property int $id_tipo_alistamiento
 * @property int $id_activo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo $activo
 * @property TipoAlistamiento $tipoAlistamiento
 */
class TipoAlistamientoActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_alistamiento_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tipo_alistamiento', 'id_activo', 'usuario_id', 'activate'], 'required'],
            [['id_tipo_alistamiento', 'id_activo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_tipo_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAlistamiento::className(), 'targetAttribute' => ['id_tipo_alistamiento' => 'id_tipo_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tipo_alistamiento_activo' => 'Id Tipo Alistamiento Activo',
            'id_tipo_alistamiento' => 'Id Tipo Alistamiento',
            'id_activo' => 'Id Activo',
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
    public function getTipoAlistamiento()
    {
        return $this->hasOne(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }
}
