<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rol_lesionado".
 *
 * @property int $id_rol_lesionado
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property LesionadoAccidenteIncidente[] $lesionadoAccidenteIncidentes
 * @property Empresa $empresa
 * @property RolLesionadoInvestigacionAccidenteIncidente[] $rolLesionadoInvestigacionAccidenteIncidentes
 */
class RolLesionado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rol_lesionado';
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
            'id_rol_lesionado' => 'Id Rol Lesionado',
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
    public function getLesionadoAccidenteIncidentes()
    {
        return $this->hasMany(LesionadoAccidenteIncidente::className(), ['id_rol_lesionado' => 'id_rol_lesionado']);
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
    public function getRolLesionadoInvestigacionAccidenteIncidentes()
    {
        return $this->hasMany(RolLesionadoInvestigacionAccidenteIncidente::className(), ['id_rol_lesionado' => 'id_rol_lesionado']);
    }
}
