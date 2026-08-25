<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "turno".
 *
 * @property int $id_turno
 * @property string $codigo
 * @property string $nombre
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property int $franja_horaria
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property DescansoTurno[] $descansoTurnos
 * @property Horario[] $horarios
 * @property EmpleadoHorario[] $empleadoHorarios
 * @property Empresa $empresa
 */
class Turno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'turno';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'hora_inicio', 'hora_fin', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['hora_inicio', 'hora_fin', 'fecha_creacion'], 'safe'],
            [['franja_horaria', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_empresa'], 'exist', 'skipOnError' => true, 'targetClass' => Empresa::className(), 'targetAttribute' => ['id_empresa' => 'id_empresa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_turno' => 'Id Turno',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'hora_inicio' => 'Hora Inicio',
            'hora_fin' => 'Hora Fin',
            'franja_horaria' => 'Franja Horaria',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDescansoTurnos()
    {
        return $this->hasMany(DescansoTurno::className(), ['id_turno' => 'id_turno']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoHorarios()
    {
        return $this->hasMany(EmpleadoHorario::className(), ['id_turno' => 'id_turno']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getHorarios()
    {
        return $this->hasMany(Horario::className(), ['id_turno' => 'id_turno']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpresa()
    {
        return $this->hasOne(Empresa::className(), ['id_empresa' => 'id_empresa']);
    }
}
