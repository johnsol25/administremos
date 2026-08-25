<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "descanso_turno".
 *
 * @property int $id_descanso_turno
 * @property string $nombre
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_turno
 *
 * @property Turno $turno
 */
class DescansoTurno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'descanso_turno';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'hora_inicio', 'hora_fin', 'usuario_id', 'activate', 'id_turno'], 'required'],
            [['hora_inicio', 'hora_fin'], 'number'],
            [['usuario_id', 'activate', 'id_turno'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_turno'], 'exist', 'skipOnError' => true, 'targetClass' => Turno::className(), 'targetAttribute' => ['id_turno' => 'id_turno']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_descanso_turno' => 'Id Descanso Turno',
            'nombre' => 'Nombre',
            'hora_inicio' => 'Hora Inicio',
            'hora_fin' => 'Hora Fin',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_turno' => 'Id Turno',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTurno()
    {
        return $this->hasOne(Turno::className(), ['id_turno' => 'id_turno']);
    }
}
