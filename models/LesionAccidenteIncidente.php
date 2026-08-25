<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lesion_accidente_incidente".
 *
 * @property int $id_lesion_accidente_incidente
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property LesionAccIncLesionadoAcInc[] $lesionAccIncLesionadoAcIncs
 * @property Empresa $empresa
 * @property LesionOperadorAccidenteIncidente[] $lesionOperadorAccidenteIncidentes
 */
class LesionAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lesion_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'id_empresa'], 'required'],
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
            'id_lesion_accidente_incidente' => 'Id Lesion Accidente Incidente',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionAccIncLesionadoAcIncs()
    {
        return $this->hasMany(LesionAccIncLesionadoAcInc::className(), ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionOperadorAccidenteIncidentes()
    {
        return $this->hasMany(LesionOperadorAccidenteIncidente::className(), ['id_lesion_accidente_incidente' => 'id_lesion_accidente_incidente']);
    }
}
