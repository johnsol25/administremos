<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soporte_pnc_tarea".
 *
 * @property int $id_soporte_pnc_tarea
 * @property int $id_pnc_tarea
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property PncTarea $pncTarea
 */
class SoportePncTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soporte_pnc_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pnc_tarea', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['id_pnc_tarea', 'usuario_id', 'activate'], 'integer'],
            [['nombre'], 'string'],
            [['fecha_creacion'], 'safe'],
            [['id_pnc_tarea'], 'exist', 'skipOnError' => true, 'targetClass' => PncTarea::className(), 'targetAttribute' => ['id_pnc_tarea' => 'id_pnc_tarea']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soporte_pnc_tarea' => 'Id Soporte Pnc Tarea',
            'id_pnc_tarea' => 'Id Pnc Tarea',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPncTarea()
    {
        return $this->hasOne(PncTarea::className(), ['id_pnc_tarea' => 'id_pnc_tarea']);
    }
}
