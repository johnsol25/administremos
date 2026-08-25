<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "permiso_trabajo_tarea_politica".
 *
 * @property int $id_tarea_politica
 * @property int $id_permiso_trabajo
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property PermisoTrabajo $permisoTrabajo
 * @property TareaPolitica $tareaPolitica
 */
class PermisoTrabajoTareaPolitica extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permiso_trabajo_tarea_politica';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_politica', 'id_permiso_trabajo', 'fecha_creacion', 'usuario_id', 'activate'], 'required'],
            [['id_tarea_politica', 'id_permiso_trabajo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_politica', 'id_permiso_trabajo', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_tarea_politica', 'id_permiso_trabajo', 'fecha_creacion', 'activate']],
            [['id_permiso_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => PermisoTrabajo::className(), 'targetAttribute' => ['id_permiso_trabajo' => 'id_permiso_trabajo']],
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
            'id_permiso_trabajo' => 'Id Permiso Trabajo',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPermisoTrabajo()
    {
        return $this->hasOne(PermisoTrabajo::className(), ['id_permiso_trabajo' => 'id_permiso_trabajo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }
}
