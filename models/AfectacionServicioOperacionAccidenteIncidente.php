<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "afectacion_servicio_operacion_accidente_incidente".
 *
 * @property int $id_afectacion_servicio_operacion_accidente_incidente
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property AfecSerOpeAccIncAccInc[] $afecSerOpeAccIncAccIncs
 * @property Empresa $empresa
 */
class AfectacionServicioOperacionAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'afectacion_servicio_operacion_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_afectacion_servicio_operacion_accidente_incidente' => 'Id Afectacion Servicio Operacion Accidente Incidente',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAfecSerOpeAccIncAccIncs()
    {
        return $this->hasMany(AfecSerOpeAccIncAccInc::className(), ['id_afectacion_servicio_operacion_accidente_incidente' => 'id_afectacion_servicio_operacion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
