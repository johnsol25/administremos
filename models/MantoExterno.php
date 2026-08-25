<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "manto_externo".
 *
 * @property int $id_manto_externo
 * @property string $fecha
 * @property string $observaciones
 * @property int $kilometraje
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property int $id_solicitud_trabajo
 * @property string $costo
 * @property int $id_area
 * @property int $id_empresa
 *
 * @property Area $area
 * @property Empresa $empresa
 *
 * @property Documento[] $documentos
 */
class MantoExterno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'manto_externo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha', 'kilometraje', 'usuario_id', 'id_activo', 'id_solicitud_trabajo', 'id_area', 'id_empresa'], 'required'],
            [['fecha', 'fecha_creacion'], 'safe'],
            [['observaciones', 'costo'], 'string'],
            [['kilometraje', 'usuario_id', 'activate', 'id_activo', 'id_solicitud_trabajo', 'id_area', 'id_empresa'], 'integer'],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_manto_externo' => 'Id Mantenimiento',
            'fecha' => 'Fecha',
            'observaciones' => 'Observaciones',
            'kilometraje' => 'Vlr Variable Control',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_activo' => 'Activo',
            'codigo' => 'Código Activo',
            'placa' => 'Placa',
            'id_solicitud_trabajo' => 'Orden Trabajo',
            'costo' => 'Costo ($)',
            'id_area' => 'Id Area',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasMany(Documento::className(), ['id_manto_externo' => 'id_manto_externo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
