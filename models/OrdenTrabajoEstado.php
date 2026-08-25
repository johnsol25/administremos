<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "orden_trabajo_estado".
 *
 * @property int $id_orden_trabajo
 * @property int $id_estado
 * @property string $fecha_inicio
 * @property string $fin
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_id
 *
 * @property Estado $estado
 * @property OrdenTrabajo $ordenTrabajo
 */
class OrdenTrabajoEstado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'orden_trabajo_estado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_orden_trabajo', 'id_estado', 'fecha_inicio', 'fecha_fin', 'fecha_creacion', 'usuario_id'], 'required'],
            [['id_orden_trabajo', 'id_estado', 'activate', 'usuario_id'], 'integer'],
            [['fecha_inicio', 'fecha_fin', 'fecha_creacion'], 'safe'],
            [['id_orden_trabajo', 'id_estado', 'fecha_creacion'], 'unique', 'targetAttribute' => ['id_orden_trabajo', 'id_estado', 'fecha_creacion']],
            [['id_estado'], 'exist', 'skipOnError' => true, 'targetClass' => Estado::className(), 'targetAttribute' => ['id_estado' => 'id_estado']],
            [['id_orden_trabajo'], 'exist', 'skipOnError' => true, 'targetClass' => OrdenTrabajo::className(), 'targetAttribute' => ['id_orden_trabajo' => 'id_orden_trabajo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_orden_trabajo' => 'Id Orden Trabajo',
            'id_estado' => 'Id Estado',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'usuario_id' => 'Usuario ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstado()
    {
        return $this->hasOne(Estado::className(), ['id_estado' => 'id_estado']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenTrabajo()
    {
        return $this->hasOne(OrdenTrabajo::className(), ['id_orden_trabajo' => 'id_orden_trabajo']);
    }
}
