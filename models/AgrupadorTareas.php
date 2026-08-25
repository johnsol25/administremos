<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agrupador_tareas".
 *
 * @property int $id_agrupador_tareas
 * @property string $codigo
 * @property string $nombre
 * @property int $ponderacion
 * @property int $tipo_agrupador_tareas
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 */
class AgrupadorTareas extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agrupador_tareas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'tipo_agrupador_tareas', 'usuario_id', 'activate', 'id_empresa'], 'required'],
            [['ponderacion', 'tipo_agrupador_tareas', 'usuario_id', 'activate', 'id_empresa'], 'integer'],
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
            'id_agrupador_tareas' => 'Id Agrupador Tareas',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
			'ponderacion' => 'Ponderación(%)',
            'tipo_agrupador_tareas' => 'Tipo Agrupador Tareas',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
        ];
    }
}
