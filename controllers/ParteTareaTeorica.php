<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_tarea_teorica".
 *
 * @property int $id_parte
 * @property int $id_tarea_teorica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Parte $parte
 * @property TareaTeorica $tareaTeorica
 */
class ParteTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'id_tarea_teorica', 'usuario_id', 'activate'], 'required'],
            [['id_parte', 'id_tarea_teorica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_parte', 'id_tarea_teorica'], 'unique', 'targetAttribute' => ['id_parte', 'id_tarea_teorica']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte' => 'Id Parte',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
