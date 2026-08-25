<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "responsabilidad_autoridad_tarea_teorica".
 *
 * @property int $id_responsabilidad_autoridad
 * @property int $id_tarea_teorica
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property ResponsabilidadAutoridad $responsabilidadAutoridad
 * @property TareaTeorica $tareaTeorica
 */
class ResponsabilidadAutoridadTareaTeorica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'responsabilidad_autoridad_tarea_teorica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_responsabilidad_autoridad', 'id_tarea_teorica', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_responsabilidad_autoridad', 'id_tarea_teorica', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_responsabilidad_autoridad', 'id_tarea_teorica', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_responsabilidad_autoridad', 'id_tarea_teorica', 'fecha_creacion', 'activate']],
            [['id_responsabilidad_autoridad'], 'exist', 'skipOnError' => true, 'targetClass' => ResponsabilidadAutoridad::className(), 'targetAttribute' => ['id_responsabilidad_autoridad' => 'id_responsabilidad_autoridad']],
            [['id_tarea_teorica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaTeorica::className(), 'targetAttribute' => ['id_tarea_teorica' => 'id_tarea_teorica']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_responsabilidad_autoridad' => 'Id Responsabilidad Autoridad',
            'id_tarea_teorica' => 'Id Tarea Teorica',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResponsabilidadAutoridad()
    {
        return $this->hasOne(ResponsabilidadAutoridad::className(), ['id_responsabilidad_autoridad' => 'id_responsabilidad_autoridad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeorica()
    {
        return $this->hasOne(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica']);
    }
}
