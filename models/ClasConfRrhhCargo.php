<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "clas_conf_rrhh_cargo".
 *
 * @property int $id_clas_conf_rrhh
 * @property int $id_cargo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Cargo $cargo
 * @property ClasificacionConfiabilidadRrhh $clasConfRrhh
 */
class ClasConfRrhhCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clas_conf_rrhh_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_clas_conf_rrhh', 'id_cargo', 'usuario_id','lider_servicio'], 'required'],
            [['id_clas_conf_rrhh', 'id_cargo', 'usuario_id', 'activate','lider_servicio'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_clas_conf_rrhh', 'id_cargo','lider_servicio'], 'unique', 'targetAttribute' => ['id_clas_conf_rrhh', 'id_cargo','lider_servicio']],
            [['id_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['id_cargo' => 'id_cargo']],
            [['id_clas_conf_rrhh'], 'exist', 'skipOnError' => true, 'targetClass' => ClasificacionConfiabilidadRrhh::className(), 'targetAttribute' => ['id_clas_conf_rrhh' => 'id_clas_conf_rrhh']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_clas_conf_rrhh' => 'Id Clas Conf Rrhh',
            'id_cargo' => 'Id Cargo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'lider_servicio' => 'lider servicio',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCargo()
    {
        return $this->hasOne(Cargo::className(), ['id_cargo' => 'id_cargo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClasConfRrhh()
    {
        return $this->hasOne(ClasificacionConfiabilidadRrhh::className(), ['id_clas_conf_rrhh' => 'id_clas_conf_rrhh']);
    }
}
