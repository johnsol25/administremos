<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "oficio".
 *
 * @property int $id_oficio
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 *
 * @property EmpleadoOficio[] $empleadoOficios
 * @property Empleado[] $empleados
 * @property Tarea[] $tareas
 * @property TareaTeoricaOficio[] $tareaTeoricaOficios
 * @property TareaTeorica[] $tareaTeoricas
 */
class Oficio extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'oficio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'activate', 'id_empresa'], 'required'],
            [['usuario_id', 'activate', 'id_empresa'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_oficio' => 'Id Oficio',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleadoOficios()
    {
        return $this->hasMany(EmpleadoOficio::className(), ['id_oficio' => 'id_oficio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmpleados()
    {
        return $this->hasMany(Empleado::className(), ['id_empleado' => 'id_empleado'])->viaTable('empleado_oficio', ['id_oficio' => 'id_oficio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_oficio' => 'id_oficio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricaOficios()
    {
        return $this->hasMany(TareaTeoricaOficio::className(), ['id_oficio' => 'id_oficio']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaTeoricas()
    {
        return $this->hasMany(TareaTeorica::className(), ['id_tarea_teorica' => 'id_tarea_teorica'])->viaTable('tarea_teorica_oficio', ['id_oficio' => 'id_oficio']);
    }
}
