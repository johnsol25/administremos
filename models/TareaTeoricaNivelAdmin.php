<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_teorica_nivel_admin".
 *
 * @property int $id_tarea_teorica
 * @property int $id_nivel_administrativo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property NivelAdministrativo $nivelAdministrativo
 * @property TareaTeorica $tareaTeorica
 */
class TareaTeoricaNivelAdmin extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_teorica_nivel_admin';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_teorica', 'id_nivel_administrativo', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_tarea_teorica', 'id_nivel_administrativo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_teorica', 'id_nivel_administrativo', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_tarea_teorica', 'id_nivel_administrativo', 'fecha_creacion', 'activate']],
            [['id_nivel_administrativo'], 'exist', 'skipOnError' => true, 'targetClass' => NivelAdministrativo::className(), 'targetAttribute' => ['id_nivel_administrativo' => 'id_nivel_administrativo']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'id_nivel_administrativo' => 'Id Nivel Administrativo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNivelAdministrativo()
    {
        return $this->hasOne(NivelAdministrativo::className(), ['id_nivel_administrativo' => 'id_nivel_administrativo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
