<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "empleado_contratante".
 *
 * @property int $id_empleado_contratante
 * @property string $codigo
 * @property string $nombre
 * @property int $nro_documento
 * @property string $firma
 * @property string $area
 * @property string $cargo
 * @property int $responsable 1-Responsable 0-No responsable
 * @property int $telefono
 * @property string $correo_electronico
 * @property string $direccion
 * @property int $id_contratante
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Contratante $contratante
 */
class EmpleadoContratante extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'empleado_contratante';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'nro_documento', 'area', 'cargo', 'telefono', 'direccion', 'id_contratante', 'usuario_id', 'activate'], 'required'],
            [['nro_documento', 'responsable', 'telefono', 'id_contratante', 'usuario_id', 'activate'], 'integer'],
            [['firma'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'area', 'cargo', 'correo_electronico', 'direccion'], 'string', 'max' => 255],
            [['id_contratante'], 'exist', 'skipOnError' => true, 'targetClass' => Contratante::className(), 'targetAttribute' => ['id_contratante' => 'id_contratante']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_empleado_contratante' => 'Id Empleado Contratante',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'nro_documento' => 'Nro Documento',
            'firma' => 'Firma',
            'area' => 'Area',
            'cargo' => 'Cargo',
            'responsable' => '1-Responsable 0-No responsable',
            'telefono' => 'Telefono',
            'correo_electronico' => 'Correo Electronico',
            'direccion' => 'Direccion',
            'id_contratante' => 'Id Contratante',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContratante()
    {
        return $this->hasOne(Contratante::className(), ['id_contratante' => 'id_contratante']);
    }
}