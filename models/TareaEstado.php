<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_estado".
 *
 * @property int $id_estado
 * @property int $id_tarea 
 * @property string $fecha_inicio
 * @property string $fin
 * @property string $observacion
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_id
 *
 * @property Estado $estado
 * @property Tarea $tarea
 */
class TareaEstado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_estado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_estado', 'fecha_inicio', 'fecha_fin', 'fecha_creacion', 'id_tarea', 'usuario_id'], 'required'],
            [['id_estado', 'activate', 'id_tarea', 'usuario_id'], 'integer'],
            [['observacion'], 'string'],
            [['fecha_inicio', 'fecha_fin', 'fecha_creacion'], 'safe'],
            [['id_estado', 'fecha_creacion', 'id_tarea'], 'unique', 'targetAttribute' => ['id_estado', 'fecha_creacion', 'id_tarea']],
            [['id_estado'], 'exist', 'skipOnError' => true, 'targetClass' => Estado::className(), 'targetAttribute' => ['id_estado' => 'id_estado']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_estado' => 'Id Estado',
            'id_tarea' => 'Id Tarea',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'observacion' => 'Observacion',			
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Estado',
            'usuario_id' => 'Usuario ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstado()
    {
        return $this->hasOne(Estado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
