<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "herramienta_tarea_teorica".
 *
 * @property int $id_herramienta
 * @property int $id_tarea_teorica
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Herramienta $herramienta
 * @property TareaTeorica $tareaTeorica
 */
class HerramientaTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'herramienta_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_herramienta', 'id_tarea_teorica', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_herramienta', 'id_tarea_teorica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_herramienta', 'id_tarea_teorica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_herramienta', 'id_tarea_teorica', 'fecha_creacion', 'activate']],
            [['id_herramienta'], 'exist', 'skipOnError' => true, 'targetClass' => Herramienta::className(), 'targetAttribute' => ['id_herramienta' => 'id_herramienta']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_herramienta' => 'Id Herramienta',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHerramienta()
    {
        return $this->hasOne(Herramienta::className(), ['id_herramienta' => 'id_herramienta']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
