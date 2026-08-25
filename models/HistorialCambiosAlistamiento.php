<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historial_cambios_alistamiento".
 *
 * @property int $id_historial_cambios_alistamiento
 * @property int $id_alistamiento
 * @property string $novedad_old
 * @property string $novedad_new
 * @property string $observacion_old
 * @property string $observacion_new
 * @property int $id_solucion_novedad_old
 * @property int $id_solucion_novedad_new
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Alistamiento $alistamiento
 */
class HistorialCambiosAlistamiento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historial_cambios_alistamiento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alistamiento', 'novedad_old', 'novedad_new', 'usuario_id', 'activate'], 'required'],
            [['id_alistamiento', 'id_solucion_novedad_old', 'id_solucion_novedad_new', 'usuario_id', 'activate'], 'integer'],
            [['novedad_old', 'novedad_new', 'observacion_old', 'observacion_new'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => Alistamiento::className(), 'targetAttribute' => ['id_alistamiento' => 'id_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_historial_cambios_alistamiento' => 'Id Historial Cambios Alistamiento',
            'id_alistamiento' => 'Id Alistamiento',
            'novedad_old' => 'Novedad Old',
            'novedad_new' => 'Novedad New',
            'observacion_old' => 'Observacion Old',
            'observacion_new' => 'Observacion New',
            'id_solucion_novedad_old' => 'Id Solucion Novedad Old',
            'id_solucion_novedad_new' => 'Id Solucion Novedad New',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlistamiento()
    {
        return $this->hasOne(Alistamiento::className(), ['id_alistamiento' => 'id_alistamiento']);
    }
}
