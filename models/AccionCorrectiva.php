<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "accion_correctiva".
 *
 * @property int $id_accion_correctiva
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property Empresa $empresa
 * @property AccionMejora[] $accionMejoras
 * @property InvestigacionAccidenteIncidenteAccionesCorrecMejor[] $investigacionAccidenteIncidenteAccionesCorrecMejors
 */
class AccionCorrectiva extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accion_correctiva';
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
            'id_accion_correctiva' => 'Id Accion Correctiva',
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
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionMejoras()
    {
        return $this->hasMany(AccionMejora::className(), ['id_accion_correctiva' => 'id_accion_correctiva']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInvestigacionAccidenteIncidenteAccionesCorrecMejors()
    {
        return $this->hasMany(InvestigacionAccidenteIncidenteAccionesCorrecMejor::className(), ['id_accion_correctiva' => 'id_accion_correctiva']);
    }
}
