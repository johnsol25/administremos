<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "campo_tarea_teorica".
 *
 * @property int $id_campo
 * @property int $id_tarea_teorica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Campo $campo
 * @property TareaTeorica $tareaTeorica
 */
class CampoTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'campo_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_campo', 'id_tarea_teorica', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_campo', 'id_tarea_teorica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_campo', 'id_tarea_teorica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_campo', 'id_tarea_teorica', 'fecha_creacion', 'activate']],
            [['id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => Campo::className(), 'targetAttribute' => ['id_campo' => 'id_campo']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_campo' => 'Id Campo',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCampo()
    {
        return $this->hasOne(Campo::className(), ['id_campo' => 'id_campo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
