<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "modelo_evaluacion".
 *
 * @property int $id_modelo_evaluacion
 * @property string $codigo
 * @property string $nombre
 * @property int $cantidad_preguntas
 * @property int $aciertos_aprobacion
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property CronogramaCapacitacionPesv[] $cronogramaCapacitacionPesvs
 */
class ModeloEvaluacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'modelo_evaluacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cantidad_preguntas', 'aciertos_aprobacion', 'usuario_id'], 'required'],
            [['cantidad_preguntas', 'aciertos_aprobacion', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_modelo_evaluacion' => 'Modelo Evaluacion',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'cantidad_preguntas' => 'Cantidad Preguntas',
            'aciertos_aprobacion' => 'Aciertos Aprobacion',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCronogramaCapacitacionPesvs()
    {
        return $this->hasMany(CronogramaCapacitacionPesv::className(), ['id_modelo_evaluacion' => 'id_modelo_evaluacion']);
    }
}
