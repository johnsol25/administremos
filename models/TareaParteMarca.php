<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_parte_marca".
 *
 * @property int $id_tarea_parte_marca
 * @property int $id_tarea
 * @property int $id_parte
 * @property int $id_parte_marca
 * @property string $cantidad_planeacion
 * @property string $cantidad_programacion
 * @property string $cantidad_ejecucion
 * @property string $cantidad_cierre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $proceso 1- solicitud 2-planeacion 3-programacion 4- ejecucion 5-cierre
 * @property int $aprobado
 *
 * @property Parte $parte
 * @property ParteMarca $parteMarca
 * @property Tarea $tarea
 */
class TareaParteMarca extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_parte_marca';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea', 'cantidad_planeacion', 'id_parte', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'proceso', 'aprobado'], 'required'],
            [['id_tarea', 'id_parte', 'id_parte_marca', 'usuario_id', 'activate', 'aprobado'], 'integer'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
			[['cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre'], 'number'],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
            [['id_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => Tarea::className(), 'targetAttribute' => ['id_tarea' => 'id_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_parte_marca' => 'Id Tarea Parte Marca',
            'id_tarea' => 'Id Tarea',
            'id_parte' => 'Id Parte',
            'id_parte_marca' => 'Id Parte Marca',
            'cantidad_planeacion' => 'Cantidad Planeación',
            'cantidad_programacion' => 'Cantidad Programación',
            'cantidad_ejecucion' => 'Cantidad Ejecución',
            'cantidad_cierre' => 'Cantidad Cierre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'proceso' => 'Proceso',
            'aprobado' => 'Aprobado',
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
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTarea()
    {
        return $this->hasOne(Tarea::className(), ['id_tarea' => 'id_tarea']);
    }
}
