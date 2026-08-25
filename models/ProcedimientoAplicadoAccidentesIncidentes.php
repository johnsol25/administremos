<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "procedimiento_aplicado_accidentes_incidentes".
 *
 * @property int $id_procedimiento_aplicado_accidentes_incidentes
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property ProcAplAccIncAccInc[] $procAplAccIncAccIncs
 * @property Empresa $empresa
 */
class ProcedimientoAplicadoAccidentesIncidentes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'procedimiento_aplicado_accidentes_incidentes';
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
            'id_procedimiento_aplicado_accidentes_incidentes' => 'Id Procedimiento Aplicado Accidentes Incidentes',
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
    public function getProcAplAccIncAccIncs()
    {
        return $this->hasMany(ProcAplAccIncAccInc::className(), ['id_procedimiento_aplicado_accidentes_incidentes' => 'id_procedimiento_aplicado_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
