<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "plan_trabajo".
 *
 * @property int $id_plan_trabajo
 * @property string $codigo
 * @property string $nombre
 * @property int $valor_variable
 * @property string $fecha_inicio
 * @property string $fecha_final
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 * @property string $codigo_activo
 * @property string $placa
 *
 * @property Activo $activo
 * @property Tarea[] $tareas
 */
class PlanTrabajo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'plan_trabajo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['valor_variable', 'fecha_inicio', 'fecha_final', 'usuario_id', 'id_activo', 'codigo_activo', 'placa'], 'required'],
            [['valor_variable', 'usuario_id', 'activate', 'id_activo'], 'integer'],
            [['fecha_inicio', 'fecha_final', 'fecha_creacion'], 'safe'],
            [['codigo', 'codigo_activo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['placa'], 'string', 'max' => 6],
            [['id_activo', 'codigo_activo', 'placa'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo', 'codigo_activo' => 'codigo', 'placa' => 'placa']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_plan_trabajo' => 'Id Plan Trabajo',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'valor_variable' => 'Valor Variable',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_final' => 'Fecha Final',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'estado',
            'id_activo' => 'Id Activo',
            'codigo_activo' => 'Codigo Activo',
            'placa' => 'Placa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo', 'codigo' => 'codigo_activo', 'placa' => 'placa']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_plan_trabajo' => 'id_plan_trabajo']);
    }
}
