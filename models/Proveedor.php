<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "proveedor".
 *
 * @property int $id_proveedor
 * @property string $codigo
 * @property string $descripcion
 * @property string $observaciones
 * @property string $tipo
 * @property string $id_tributaria
 * @property int $calificacion
 * @property string $celular
 * @property int $telefono
 * @property string $fax
 * @property string $apartado_postal
 * @property string $direccion
 * @property string $correo_electronico
 * @property string $productos_servicios
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_ciudad
 * @property int $id_empresa
 * @property int $is_cliente
 *
 * @property ContactoProveedor[] $contactoProveedors
 * @property Empleado[] $empleados
 * @property ParteMarcaUbicacion[] $parteMarcaUbicacions
 * @property Ciudad $ciudad
 * @property TerceroAccidentesIncidentes[] $terceroAccidentesIncidentes
 */
class Proveedor extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'proveedor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tributaria','codigo','descripcion', 'celular', 'direccion', 'tipo', 'productos_servicios', 'usuario_id', 'activate', 'id_ciudad', 'id_empresa'], 'required'],
            [['observaciones'], 'string'],
            [['calificacion', 'celular', 'telefono', 'usuario_id', 'activate', 'id_ciudad', 'id_empresa', 'is_cliente'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tributaria'], 'string', 'max' => 20],
            [['codigo', 'direccion'], 'string', 'max' => 50],
            [['telefono'], 'string', 'min' => 6, 'max' => 10],
            [['celular'], 'string', 'min' => 10, 'max' => 10],
            [['codigo', 'fax', 'apartado_postal', 'direccion', 'productos_servicios'], 'string', 'max' => 50],
            [['tipo', 'descripcion', 'correo_electronico'], 'string', 'max' => 255],
            [['id_ciudad'], 'exist', 'skipOnError' => true, 'targetClass' => Ciudad::className(), 'targetAttribute' => ['id_ciudad' => 'id_ciudad']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_proveedor' => 'Id Proveedor',
            'codigo' => 'Código',
            'descripcion' => 'Descripción',
            'observaciones' => 'Observaciones',
            'tipo' => 'Nombre Comercial',
            'id_tributaria' => 'Identificación(NIT)',
            'calificacion' => 'Calificación',
            'celular' => 'Celular',
            'telefono' => 'Telefono',
            'fax' => 'Fax',
            'apartado_postal' => 'Apartado Postal',
            'direccion' => 'Dirección',
            'correo_electronico' => 'Correo Eléctronico',
            'productos_servicios' => 'Productos Servicios',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Estado',
            'id_ciudad' => 'Ciudad',
            'id_empresa' => 'Empresa',
            'is_cliente' => 'Es cliente',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContactoProveedors()
    {
        return $this->hasMany(ContactoProveedor::className(), ['id_proveedor' => 'id_proveedor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_proveedor' => 'id_proveedor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaUbicacions()
    {
        return $this->hasMany(ParteMarcaUbicacion::className(), ['id_proveedor' => 'id_proveedor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTerceroAccidentesIncidentes()
    {
        return $this->hasMany(TerceroAccidentesIncidentes::className(), ['id_proveedor' => 'id_proveedor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCiudad()
    {
        return $this->hasOne(Ciudad::className(), ['id_ciudad' => 'id_ciudad']);
    }
}
