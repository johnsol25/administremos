<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "contacto_proveedor".
 *
 * @property int $id_contacto_proveedor
 * @property string $area
 * @property string $nombre
 * @property string $cargo
 * @property string $telefono
 * @property string $correo_electronico
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_proveedor
 *
 * @property Proveedor $proveedor
 */
class ContactoProveedor extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'contacto_proveedor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['area', 'nombre', 'cargo', 'telefono', 'usuario_id', 'id_proveedor'], 'required'],
            [['usuario_id', 'activate', 'id_proveedor'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['area', 'cargo'], 'string', 'max' => 50],
            [['nombre', 'telefono', 'correo_electronico'], 'string', 'max' => 255],
            [['id_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::className(), 'targetAttribute' => ['id_proveedor' => 'id_proveedor']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_contacto_proveedor' => 'Id Contacto Proveedor',
            'area' => 'Area',
            'nombre' => 'Nombre',
            'cargo' => 'Cargo',
            'telefono' => 'Telefono',
            'correo_electronico' => 'Correo Electronico',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_proveedor' => 'Id Proveedor',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProveedor()
    {
        return $this->hasOne(Proveedor::className(), ['id_proveedor' => 'id_proveedor']);
    }
}
