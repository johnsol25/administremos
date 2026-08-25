<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "prioridad".
 *
 * @property int $id_prioridad
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property string $ejemplos
 * @property string $uso
 * @property int $ponderacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property int $plazo
 *
 * @property CronogramaBitacora[] $cronogramaBitacoras
 * @property Tarea[] $tareas
 */
class Prioridad extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'prioridad';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'uso', 'id_empresa', 'plazo'], 'required'],
            [['descripcion', 'ejemplos'], 'string'],
            [['ponderacion', 'usuario_id', 'activate', 'id_empresa', 'plazo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
            [['uso'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_prioridad' => 'Id Prioridad',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'descripcion' => 'Descripción',
            'ejemplos' => 'Ejemplos',
            'uso' => 'Uso',
            'ponderacion' => 'Ponderación',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'plazo' => 'Plazo (Días)',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaBitacoras()
    {
        return $this->hasMany(CronogramaBitacora::className(), ['id_prioridad' => 'id_prioridad']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareas()
    {
        return $this->hasMany(Tarea::className(), ['id_prioridad' => 'id_prioridad']);
    }
}
