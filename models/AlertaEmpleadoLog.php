<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "alerta_empleado_log".
 *
 * @property int $id_alerta_empleado_log
 * @property int $id_alerta
 * @property int $id_empleado
 * @property string $dml_type
 * @property string $dml_timestamp
 * @property string $dml_created_by
 */
class AlertaEmpleadoLog extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alerta_empleado_log';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_alerta', 'id_empleado', 'dml_type'], 'required'],
            [['id_alerta', 'id_empleado'], 'integer'],
            [['dml_type'], 'string'],
            [['dml_timestamp'], 'safe'],
            [['dml_created_by'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alerta_empleado_log' => 'Id Alerta Empleado Log',
            'id_alerta' => 'Id Alerta',
            'id_empleado' => 'Id Empleado',
            'dml_type' => 'Dml Type',
            'dml_timestamp' => 'Dml Timestamp',
            'dml_created_by' => 'Dml Created By',
        ];
    }
}
