<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lesionado_accidente_incidente".
 *
 * @property int $id_lesionado_accidente_incidente
 * @property int $id_rol_lesionado
 * @property string $nombre
 * @property int $cedula
 * @property int $telefono
 * @property int $dias_incapacidad
 * @property int $id_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property LesionAccIncLesionadoAcInc[] $lesionAccIncLesionadoAcIncs
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property RolLesionado $rolLesionado
 */
class LesionadoAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lesionado_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_rol_lesionado', 'nombre', 'cedula', 'telefono', 'id_accidentes_incidentes', 'usuario_id'], 'required'],
            [['id_rol_lesionado', 'cedula', 'telefono', 'dias_incapacidad', 'id_accidentes_incidentes', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_rol_lesionado'], 'exist', 'skipOnError' => true, 'targetClass' => RolLesionado::className(), 'targetAttribute' => ['id_rol_lesionado' => 'id_rol_lesionado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_lesionado_accidente_incidente' => 'Id Lesionado Accidente Incidente',
            'id_rol_lesionado' => 'Id Rol Lesionado',
            'nombre' => 'Nombre',
            'cedula' => 'Cedula',
            'telefono' => 'Telefono',
            'dias_incapacidad' => 'Dias Incapacidad',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLesionAccIncLesionadoAcIncs()
    {
        return $this->hasMany(LesionAccIncLesionadoAcInc::className(), ['id_lesionado_accidente_incidente' => 'id_lesionado_accidente_incidente']);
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
    public function getRolLesionado()
    {
        return $this->hasOne(RolLesionado::className(), ['id_rol_lesionado' => 'id_rol_lesionado']);
    }
}
