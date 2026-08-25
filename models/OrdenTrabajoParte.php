<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orden_trabajo_parte".
 *
 * @property int $id_orden_trabajo_parte
 * @property int $id_orden_trabajo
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
 * @property OrdenTrabajo $ordenTrabajo
 * @property ParteMarca $parteMarca
 * @property Parte $parte
 */
class OrdenTrabajoParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orden_trabajo_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_orden_trabajo', 'id_parte', 'cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre', 'usuario_id', 'activate', 'proceso', 'aprobado'], 'required'],
            [['id_orden_trabajo', 'id_parte', 'id_parte_marca', 'usuario_id', 'activate', 'aprobado'], 'integer'],
            [['proceso'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['cantidad_planeacion', 'cantidad_programacion', 'cantidad_ejecucion', 'cantidad_cierre'], 'number'],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_orden_trabajo_parte' => 'Id Orden Trabajo Parte',
            'id_orden_trabajo' => 'Id Orden Trabajo',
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
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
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
}
