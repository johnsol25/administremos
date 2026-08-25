<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "repuesto".
 *
 * @property int $id_repuesto
 * @property string $nombre
 * @property int $proceso 1- planeacion 2-cierre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_orden_trabajo
 *
 * @property OrdenTrabajo $ordenTrabajo
 */
class Repuesto extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'repuesto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['proceso', 'usuario_id', 'activate', 'id_orden_trabajo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_repuesto' => 'Id Repuesto',
            'nombre' => 'Nombre',
            'proceso' => '1- planeacion
2-cierre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_orden_trabajo' => 'Id Orden Trabajo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }
}
