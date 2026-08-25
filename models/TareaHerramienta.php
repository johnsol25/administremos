<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_herramienta".
 *
 * @property int $id_tarea_herramienta
 * @property int $id_herramienta
 * @property int $id_tarea
 * @property int $cantidad_planeacion
 * @property int $cantidad_programacion
 * @property int $cantidad_ejecucion
 * @property int $cantidad_cierre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $aprobado
 * @property string $proceso 1- solicitud 2- planeacion 3-programacion 4-ejecucion 5-cierre
 *
 * @property Herramienta $herramienta
 * @property Tarea $tarea
 */
class TareaHerramienta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_herramienta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_herramienta', 'id_tarea', 'cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'aprobado', 'proceso'], 'required'],
            [['id_herramienta', 'id_tarea', 'cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'aprobado'], 'integer'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_herramienta'], 'exist', 'skipOnError' => true, 'targetClass' => Herramienta::className(), 'targetAttribute' => ['id_herramienta' => 'id_herramienta']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_herramienta' => 'Id Tarea Herramienta',
            'id_herramienta' => 'Id Herramienta',
            'id_tarea' => 'Id Tarea',
            'cantidad_planeacion' => 'Cantidad Planeación',
            'cantidad_programacion' => 'Cantidad Programación',
            'cantidad_ejecucion' => 'Cantidad Ejecución',
            'cantidad_cierre' => 'Cantidad Cierre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'aprobado' => 'Aprobado',
            'proceso' => 'Proceso',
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
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
