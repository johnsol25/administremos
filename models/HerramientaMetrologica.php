<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "herramienta_metrologica".
 *
 * @property int $id_tarea_politica
 * @property int $id_herramienta
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property Herramienta $herramienta
 * @property TareaPolitica $tareaPolitica
 */
class HerramientaMetrologica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'herramienta_metrologica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_politica', 'id_herramienta', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_tarea_politica', 'id_herramienta', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_politica', 'id_herramienta', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_tarea_politica', 'id_herramienta', 'fecha_creacion', 'activate']],
            [['id_herramienta'], 'exist', 'skipOnError' => true, 'targetClass' => Herramienta::className(), 'targetAttribute' => ['id_herramienta' => 'id_herramienta']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_herramienta' => 'Id Herramienta',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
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
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
