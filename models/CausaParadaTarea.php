<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_parada_tarea".
 *
 * @property int $id_causa_parada_tarea
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $uso 1-ejecucion tarea, 2-descarte tarea
 *
 * @property CausaParadaTareaTarea[] $causaParadaTareaTareas
 */
class CausaParadaTarea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_parada_tarea';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'uso'], 'required'],
            [['usuario_id', 'activate', 'uso'], 'integer'],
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
            'id_causa_parada_tarea' => 'Id Causa Parada Tarea',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'uso' => 'Uso',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaParadaTareaTareas()
    {
        return $this->hasMany(CausaParadaTareaTarea::className(), ['id_causa_parada_tarea' => 'id_causa_parada_tarea']);
    }
}
