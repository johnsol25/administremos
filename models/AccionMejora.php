<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "accion_mejora".
 *
 * @property int $id_accion_mejora
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $id_accion_correctiva
 *
 * @property AccionCorrectiva $accionCorrectiva
 * @property Empresa $empresa
 * @property InvestigacionAccidenteIncidenteAccionesCorrecMejor[] $investigacionAccidenteIncidenteAccionesCorrecMejors
 */
class AccionMejora extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'accion_mejora';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'id_accion_correctiva'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'id_accion_correctiva'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_accion_correctiva'], 'exist', 'skipOnError' => true, 'targetClass' => AccionCorrectiva::className(), 'targetAttribute' => ['id_accion_correctiva' => 'id_accion_correctiva']],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_accion_mejora' => 'Id Accion Mejora',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'id_accion_correctiva' => 'Acción Correctiva',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccionCorrectiva()
    {
        return $this->hasOne(AccionCorrectiva::className(), ['id_accion_correctiva' => 'id_accion_correctiva']);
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
    public function getInvestigacionAccidenteIncidenteAccionesCorrecMejors()
    {
        return $this->hasMany(InvestigacionAccidenteIncidenteAccionesCorrecMejor::className(), ['id_accion_mejora' => 'id_accion_mejora']);
    }
}
