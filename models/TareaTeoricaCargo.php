<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_teorica_cargo".
 *
 * @property int $id_cargo
 * @property int $id_tarea_teorica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $orden
 *
 * @property Cargo $cargo
 * @property TareaTeorica $tareaTeorica
 */
class TareaTeoricaCargo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_teorica_cargo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cargo', 'id_tarea_teorica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_cargo', 'id_tarea_teorica', 'usuario_id', 'activate','orden'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_cargo', 'id_tarea_teorica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_cargo', 'id_tarea_teorica', 'fecha_creacion', 'activate']],
            [['id_cargo'], 'exist', 'skipOnError' => true, 'targetClass' => Cargo::className(), 'targetAttribute' => ['id_cargo' => 'id_cargo']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cargo' => 'Id Cargo',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'orden' => 'orden',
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
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
