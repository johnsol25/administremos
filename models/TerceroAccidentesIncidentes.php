<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tercero_accidentes_incidentes".
 *
 * @property int $id_tercero_accidentes_incidentes
 * @property int $identificacion
 * @property string $nombre
 * @property int $telefono
 * @property int $id_clase_activo
 * @property string $placa
 * @property int $id_marca
 * @property int $id_tipo_activo
 * @property int $id_proveedor
 * @property string $empresa_afiliadora
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_accidentes_incidentes
 *
 * @property DanosTerceroAccidentesIncidentes[] $danosTerceroAccidentesIncidentes
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property ClaseActivo $claseActivo
 * @property Marca $marca
 * @property Proveedor $proveedor
 * @property TipoActivo $tipoActivo
 */
class TerceroAccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tercero_accidentes_incidentes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['identificacion', 'nombre', 'telefono', 'usuario_id', 'activate', 'id_accidentes_incidentes'], 'required'],
            [['identificacion', 'telefono', 'id_clase_activo', 'id_marca', 'id_tipo_activo', 'id_proveedor', 'usuario_id', 'activate', 'id_accidentes_incidentes'], 'integer'],
            [['empresa_afiliadora'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['placa'], 'string', 'max' => 6],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_clase_activo'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseActivo::className(), 'targetAttribute' => ['id_clase_activo' => 'id_clase_activo']],
            [['id_marca'], 'exist', 'skipOnError' => true, 'targetClass' => Marca::className(), 'targetAttribute' => ['id_marca' => 'id_marca']],
            [['id_proveedor'], 'exist', 'skipOnError' => true, 'targetClass' => Proveedor::className(), 'targetAttribute' => ['id_proveedor' => 'id_proveedor']],
            [['id_tipo_activo'], 'exist', 'skipOnError' => true, 'targetClass' => TipoActivo::className(), 'targetAttribute' => ['id_tipo_activo' => 'id_tipo_activo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tercero_accidentes_incidentes' => 'Id Tercero Accidentes Incidentes',
            'identificacion' => 'Identificacion',
            'nombre' => 'Nombre',
            'telefono' => 'Telefono',
            'id_clase_activo' => 'Id Clase Activo',
            'placa' => 'Placa',
            'id_marca' => 'Id Marca',
            'id_tipo_activo' => 'Id Tipo Activo',
            'id_proveedor' => 'Id Proveedor',
            'empresa_afiliadora' => 'Empresa Afiliadora',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDanosTerceroAccidentesIncidentes()
    {
        return $this->hasMany(DanosTerceroAccidentesIncidentes::className(), ['id_tercero_accidentes_incidentes' => 'id_tercero_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClaseActivo()
    {
        return $this->hasOne(ClaseActivo::className(), ['id_clase_activo' => 'id_clase_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMarca()
    {
        return $this->hasOne(Marca::className(), ['id_marca' => 'id_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProveedor()
    {
        return $this->hasOne(Proveedor::className(), ['id_proveedor' => 'id_proveedor']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoActivo()
    {
        return $this->hasOne(TipoActivo::className(), ['id_tipo_activo' => 'id_tipo_activo']);
    }
}
