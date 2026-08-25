<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tarea_politica_frecuencia_clase_activo_weibull".
 *
 * @property int $id_tarea_politica_frecuencia_clase_activo_weibull
 * @property int $id_tarea_politica
 * @property int $id_clase_activo
 * @property int $id_zona_maquina
 * @property int $id_frecuencia
 * @property int $id_frecuencia_min
 * @property int $id_frecuencia_max
 * @property string $beta
 * @property string $pendiente
 * @property string $etha
 * @property string $desviacion_estandar
 * @property string $coeficiente_correlacion
 * @property string $ji_cuadrado
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 *
 * @property ClaseActivo $claseActivo
 * @property Frecuencia $frecuencia
 * @property TareaPolitica $tareaPolitica
 * @property ZonaMaquina $zonaMaquina
 */
class TareaPoliticaFrecuenciaClaseActivoWeibull extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tarea_politica_frecuencia_clase_activo_weibull';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_tarea_politica', 'id_clase_activo', 'id_zona_maquina', 'id_frecuencia', 'usuario_id', 'activate'], 'required'],
            [['id_tarea_politica', 'id_clase_activo', 'id_zona_maquina', 'id_frecuencia', 'id_frecuencia_min', 'id_frecuencia_max', 'usuario_id', 'activate'], 'integer'],
            [['beta', 'pendiente', 'etha', 'desviacion_estandar', 'coeficiente_correlacion', 'ji_cuadrado'], 'number'],
            [['fecha_creacion'], 'safe'],
            [['id_clase_activo'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseActivo::className(), 'targetAttribute' => ['id_clase_activo' => 'id_clase_activo']],
            [['id_frecuencia'], 'exist', 'skipOnError' => true, 'targetClass' => Frecuencia::className(), 'targetAttribute' => ['id_frecuencia' => 'id_frecuencia']],
            [['id_tarea_politica'], 'exist', 'skipOnError' => true, 'targetClass' => TareaPolitica::className(), 'targetAttribute' => ['id_tarea_politica' => 'id_tarea_politica']],
            [['id_zona_maquina'], 'exist', 'skipOnError' => true, 'targetClass' => ZonaMaquina::className(), 'targetAttribute' => ['id_zona_maquina' => 'id_zona_maquina']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_tarea_politica_frecuencia_clase_activo_weibull' => 'Id Tarea Politica Frecuencia Clase Activo Weibull',
            'id_tarea_politica' => 'Id Tarea Politica',
            'id_clase_activo' => 'Id Clase Activo',
            'id_zona_maquina' => 'Id Zona Maquina',
            'id_frecuencia' => 'Id Frecuencia',
            'id_frecuencia_min' => 'Id Frecuencia Min',
            'id_frecuencia_max' => 'Id Frecuencia Max',
            'beta' => 'Beta',
            'pendiente' => 'Pendiente',
            'etha' => 'Etha',
            'desviacion_estandar' => 'Desviacion Estandar',
            'coeficiente_correlacion' => 'Coeficiente Correlacion',
            'ji_cuadrado' => 'Ji Cuadrado',
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClaseActivo()
    {
        return $this->hasOne(ClaseActivo::className(), ['id_clase_activo' => 'id_clase_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFrecuencia()
    {
        return $this->hasOne(Frecuencia::className(), ['id_frecuencia' => 'id_frecuencia']);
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
    public function getZonaMaquina()
    {
        return $this->hasOne(ZonaMaquina::className(), ['id_zona_maquina' => 'id_zona_maquina']);
    }
}
