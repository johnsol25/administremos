<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orden_trabajo_herramienta".
 *
 * @property int $id_orden_trabajo_herramienta
 * @property int $id_herramienta
 * @property int $cantidad_planeacion
 * @property int $cantidad_programacion
 * @property int $cantidad_ejecucion
 * @property int $cantidad_cierre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $aprobado
 * @property string $proceso 1- solicitud 2-planeacion 3-programacion 4- ejecucion 5-cierre
 * @property int $id_orden_trabajo
 *
 * @property Herramienta $herramienta
 * @property OrdenTrabajo $ordenTrabajo
 */
class OrdenTrabajoHerramienta extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orden_trabajo_herramienta';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_herramienta', 'cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'aprobado', 'proceso', 'id_orden_trabajo'], 'required'],
            [['id_herramienta', 'cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'aprobado', 'id_orden_trabajo'], 'integer'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_herramienta'], 'exist', 'skipOnError' => true, 'targetClass' => Herramienta::className(), 'targetAttribute' => ['id_herramienta' => 'id_herramienta']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_orden_trabajo_herramienta' => 'Id Orden Trabajo Herramienta',
            'id_herramienta' => 'Id Herramienta',
            'cantidad_planeacion' => 'Cantidad Planeación',
            'cantidad_programacion' => 'Cantidad Programación',
            'cantidad_ejecucion' => 'Cantidad Ejecución',
            'cantidad_cierre' => 'Cantidad Cierre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'aprobado' => 'Aprobado',
            'proceso' => 'Proceso',
            'id_orden_trabajo' => 'Id Orden Trabajo',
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
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }
}
