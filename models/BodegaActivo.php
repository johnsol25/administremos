<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bodega_activo".
 *
 * @property int $id_activo
 * @property string $codigo
 * @property string $placa
 * @property int $id_bodega
 * @property int $id_ubicacion
 * @property int $posicion_absoluta
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $profundidad_interna
 * @property string $profundidad_central
 * @property string $profundidad_externa
 * @property int $presion_actual
 * @property string $nro_orden_trabajo
 * @property int $id_detalle_transaccion
 * @property string $observacion
 * @property string $id_tarea
 * @property int $nro_novedad
 * @property string $taxonomia
 *
 * @property Activo $activo
 * @property Bodega $bodega
 */
class BodegaActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bodega_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_activo', 'codigo', 'id_bodega', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_activo', 'id_bodega', 'id_ubicacion', 'posicion_absoluta', 'usuario_id', 'activate', 'presion_actual', 'nro_orden_trabajo', 'id_detalle_transaccion', 'id_tarea', 'nro_novedad'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['profundidad_interna', 'profundidad_central', 'profundidad_externa'], 'number'],
            [['observacion', 'taxonomia'], 'string'],
            [['codigo'], 'string', 'max' => 50],
            [['placa'], 'string', 'max' => 6],
            [['id_activo', 'codigo', 'id_bodega', 'fecha_creacion', 'activate', 'id_tarea'], 'unique', 'targetAttribute' => ['id_activo', 'codigo', 'id_bodega', 'fecha_creacion', 'activate', 'id_tarea']],
            [['id_activo', 'codigo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo' => 'codigo']],
            [['id_bodega'], 'exist', 'skipOnError' => true, 'targetClass' => Bodega::className(), 'targetAttribute' => ['id_bodega' => 'id_bodega']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_activo' => 'Id Activo',
            'codigo' => 'Codigo',
            'placa' => 'Placa',
            'id_bodega' => 'Id Bodega',
            'id_ubicacion' => 'Id Ubicacion',
            'posicion_absoluta' => 'Posicion Absoluta',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'profundidad_interna' => 'Profundidad Interna',
            'profundidad_central' => 'Profundidad Central',
            'profundidad_externa' => 'Profundidad Externa',
            'presion_actual' => 'Presion Actual',
            'nro_orden_trabajo' => 'Nro Orden Trabajo',
            'id_detalle_transaccion' => 'Id Detalle Transaccion',
            'observacion' => 'Observación',
            'id_tarea' => 'Id Tarea',
            'nro_novedad' => 'Nro Novedad',
            'taxonomia' => 'Taxonomía',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBodega()
    {
        return $this->hasOne(Bodega::className(), ['id_bodega' => 'id_bodega']);
    }
}
