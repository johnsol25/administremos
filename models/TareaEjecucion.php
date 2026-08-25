<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_ejecucion".
 *
 * @property int $id_tarea_ejecucion
 * @property int $id_estado
 * @property int $tarea_ejecucion_padre_id
 * @property int $id_tarea
 * @property int $activate
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $id_tarea_politica
 * @property int $id_orden_trabajo 
 *
 * @property CausaParadaTareaTarea[] $causaParadaTareaTareas
 * @property TareaPolitica $tareaPolitica
 * @property Tarea $tarea
 * @property Estado $estado
 */
class TareaEjecucion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_ejecucion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_estado', 'activate', 'usuario_id', 'id_orden_trabajo'], 'required'],
            [['id_estado', 'tarea_ejecucion_padre_id', 'id_tarea', 'activate', 'usuario_id', 'id_tarea_politica', 'id_orden_trabajo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
	        [['id_estado'], 'exist', 'skipOnError' => true, 'targetClass' => Estado::className(), 'targetAttribute' => ['id_estado' => 'id_estado']],
		];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_ejecucion' => 'Id Tarea Ejecucion',
            'id_estado' => 'Id Estado',
            'tarea_ejecucion_padre_id' => 'Tarea Ejecucion Padre ID',
            'id_tarea' => 'Id Tarea',
            'activate' => 'Activate',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'id_tarea_politica' => 'Id Tarea Politica',
			'id_orden_trabajo' => 'Id Orden Trabajo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaParadaTareaTareas()
    {
        return $this->hasMany(CausaParadaTareaTarea::className(), ['id_tarea_ejecucion' => 'id_tarea_ejecucion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPolitica()
    {
        return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
	
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstado()
    {
        return $this->hasOne(Estado::className(), ['id_estado' => 'id_estado']);
    }
}
