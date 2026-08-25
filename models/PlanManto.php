<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "plan_trabajo".
 *
 * @property int $id_plan_trabajo
 * @property int $valor_variable
 * @property string $fecha_inicio
 * @property string $fecha_final
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_activo
 * @property int $id_tarea_politica
 * @property string $f_ultima_ejecucion
 * @property string $nombre
 *
 * @property Activo $activo
 * @property TareaPolitica $tareaPolitica 
 * @property Tarea[] $tareas
 */
class PlanManto extends \yii\db\ActiveRecord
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
            [['valor_variable', 'fecha_inicio', 'usuario_id', 'activate', 'id_activo', 'id_tarea_politica'], 'required'],
            [['valor_variable', 'usuario_id', 'activate', 'id_activo', 'id_tarea_politica'], 'integer'],
            [['fecha_inicio', 'fecha_final', 'fecha_creacion', 'f_ultima_ejecucion'], 'safe'],
            [['nombre'], 'string', 'max' => 255],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']], 
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_plan_trabajo' => 'Id Plan Trabajo',
            'valor_variable' => 'valor variable inicial',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_final' => 'Fecha Final',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_activo' => 'Id Activo',
            'id_tarea_politica' => 'Id Tarea Politica',
            'f_ultima_ejecucion' => 'F Ultima Ejecucion',
            'nombre' => 'Nombre',
        ];
    }


   /**
    * @return \yii\db\ActiveQuery
    */
   public function getTareaPolitica() 
   { 
       return $this->hasOne(TareaPolitica::className(), ['id_tarea_politica' => 'id_tarea_politica']); 
   }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_plan_trabajo' => 'id_plan_trabajo']);
    }
}
