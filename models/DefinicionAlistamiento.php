<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "definicion_alistamiento".
 *
 * @property int $id_definicion_alistamiento
 * @property string $nombre
 * @property string $descripcion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tipo_alistamiento
 *
 * @property TipoAlistamiento $tipoAlistamiento
 */
class DefinicionAlistamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'definicion_alistamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'descripcion', 'usuario_id', 'activate', 'id_tipo_alistamiento'], 'required'],
            [['usuario_id', 'activate', 'id_tipo_alistamiento'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['descripcion'], 'string', 'max' => 500],
            [['id_tipo_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAlistamiento::className(), 'targetAttribute' => ['id_tipo_alistamiento' => 'id_tipo_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_definicion_alistamiento' => 'Id Definicion Alistamiento',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripcion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_tipo_alistamiento' => 'Id Tipo Alistamiento',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamiento()
    {
        return $this->hasOne(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }
}
