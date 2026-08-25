<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ObservacionTarea".
 *
 * @property int $id_observacion_tarea
 * @property string $observacion
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tarea
 * @property int $usuario_id
 *
 * @property Tarea $tarea
 */
class ObservacionTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'observacion_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_creacion', 'id_tarea', 'usuario_id'], 'required'],
            [['activate', 'id_tarea', 'usuario_id'], 'integer'],
            [['observacion'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_observacion_tarea' => 'Id Observación Tarea',
            'observacion' => 'Observación',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_tarea' => 'Id Tarea',
            'usuario_id' => 'Usuario Creador',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
