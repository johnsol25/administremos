<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca_ubicacion".
 *
 * @property int $id_parte_marca_ubicacion
 * @property int $tipo
 * @property string $lugar_consecucion
 * @property string $tiempo_respuesta
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $localidad_id
 * @property int $parte_marca_id
 * @property int $id_proveedor
 *
 * @property Localidad $localidad
 * @property ParteMarca $parteMarca
 * @property Proveedor $proveedor
 */
class ParteMarcaUbicacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca_ubicacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipo', 'usuario_id', 'activate', 'localidad_id', 'parte_marca_id', 'id_proveedor'], 'integer'],
            [['tiempo_respuesta'], 'number'],
            [['usuario_id'], 'required'],
            [['fecha_creacion'], 'safe'],
            [['lugar_consecucion'], 'string', 'max' => 50],
            [['localidad_id'], 'exist', 'skipOnError' => true, 'targetClass' => Localidad::className(), 'targetAttribute' => ['localidad_id' => 'id_localidad']],
            [['parte_marca_id'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['parte_marca_id' => 'id_parte_marca']],
            [['id_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::className(), 'targetAttribute' => ['id_proveedor' => 'id_proveedor']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_marca_ubicacion' => 'Id Parte Marca Ubicacion',
            'tipo' => 'Tipo',
            'lugar_consecucion' => 'Lugar Consecucion',
            'tiempo_respuesta' => 'Tiempo Respuesta',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'localidad_id' => 'Localidad ID',
            'parte_marca_id' => 'Parte Marca ID',
            'id_proveedor' => 'Id Proveedor',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLocalidad()
    {
        return $this->hasOne(Localidad::className(), ['id_localidad' => 'localidad_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'parte_marca_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProveedor()
    {
        return $this->hasOne(Proveedor::className(), ['id_proveedor' => 'id_proveedor']);
    }
}
