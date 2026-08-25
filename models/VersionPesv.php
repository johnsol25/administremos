<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "version_pesv".
 *
 * @property int $id_version_pesv
 * @property int $nro_version
 * @property string $descripcion
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $id_empleado_implementacion
 * @property int $id_empleado_auditor
 * @property int $id_misionalidad
 * @property int $id_tamano_organizacion
 *
 * @property Activo[] $activos
 * @property CronogramaCapacitacionPesv[] $cronogramaCapacitacionPesvs
 * @property CronogramaImplementacionPesv[] $cronogramaImplementacionPesvs
 * @property IndicadorPesv[] $indicadorPesvs
 * @property Empresa $empresa
 */
class VersionPesv extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'version_pesv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nro_version', 'fecha_inicio', 'fecha_fin', 'usuario_id', 'id_empresa'], 'required'],
            [['nro_version', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['descripcion'], 'string'],
            [['fecha_inicio', 'fecha_fin', 'fecha_creacion'], 'safe'],
            [['nro_version', 'id_empresa', 'activate'], 'unique', 'targetAttribute' => ['nro_version', 'id_empresa', 'activate']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_version_pesv' => 'Id Version Pesv',
            'nro_version' => 'Nro Version',
            'descripcion' => 'Descripcion',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivos()
    {
        return $this->hasMany(Activo::className(), ['id_version_pesv' => 'id_version_pesv', 'id_empresa' => 'id_empresa', 'id_tipo_empresa' => 'id_tipo_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaCapacitacionPesvs()
    {
        return $this->hasMany(CronogramaCapacitacionPesv::className(), ['id_version_pesv' => 'id_version_pesv', 'id_empresa' => 'id_empresa', 'id_tipo_empresa' => 'id_tipo_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaImplementacionPesvs()
    {
        return $this->hasMany(CronogramaImplementacionPesv::className(), ['id_version_pesv' => 'id_version_pesv', 'id_empresa' => 'id_empresa', 'id_tipo_empresa' => 'id_tipo_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesvs()
    {
        return $this->hasMany(IndicadorPesv::className(), ['id_version_pesv' => 'id_version_pesv', 'id_empresa' => 'id_empresa', 'id_tipo_empresa' => 'id_tipo_empresa']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
