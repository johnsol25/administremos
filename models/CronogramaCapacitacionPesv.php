<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cronograma_capacitacion_pesv".
 *
 * @property int $id_cronograma_capacitacion_pesv
 * @property string $codigo
 * @property string $actor_vial
 * @property string $tema
 * @property int $intensidad_horaria
 * @property int $periodicidad_meses
 * @property string $responsable
 * @property string $fecha_inicio_ejecucion
 * @property string $entidad_responsable
 * @property string $recursos
 * @property string $numero_aciertos_aprobacion
 * @property int $cantidad_personas_capacitadas_planeacion
 * @property int $cantidad_personas_capacitadas_ejecucion
 * @property string $fecha_cumplimiento_inicial
 * @property string $fecha_cumplimiento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_modelo_evaluacion
 * @property int $id_version_pesv
 *
 * @property ModeloEvaluacion $modeloEvaluacion
 * @property VersionPesv $versionPesv
 */
class CronogramaCapacitacionPesv extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cronograma_capacitacion_pesv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['actor_vial', 'tema', 'intensidad_horaria', 'periodicidad_meses', 'responsable', 'fecha_inicio_ejecucion', 'entidad_responsable', 'recursos', 'numero_aciertos_aprobacion', 'cantidad_personas_capacitadas_planeacion', 'fecha_cumplimiento_inicial', 'usuario_id', 'id_modelo_evaluacion', 'id_version_pesv'], 'required'],
            [['tema'], 'string'],
            [['intensidad_horaria', 'periodicidad_meses', 'cantidad_personas_capacitadas_planeacion', 'cantidad_personas_capacitadas_ejecucion', 'usuario_id', 'activate', 'id_modelo_evaluacion', 'id_version_pesv'], 'integer'],
            [['fecha_inicio_ejecucion', 'fecha_cumplimiento_inicial', 'fecha_cumplimiento', 'fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 50],
            [['actor_vial', 'responsable', 'entidad_responsable', 'recursos'], 'string', 'max' => 255],
            [['numero_aciertos_aprobacion'], 'string', 'max' => 100],
            [['id_modelo_evaluacion'], 'exist', 'skipOnError' => true, 'targetClass' => ModeloEvaluacion::className(), 'targetAttribute' => ['id_modelo_evaluacion' => 'id_modelo_evaluacion']],
            [['id_version_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => VersionPesv::className(), 'targetAttribute' => ['id_version_pesv' => 'id_version_pesv']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cronograma_capacitacion_pesv' => 'Id Cronograma Capacitacion Pesv',
            'codigo' => 'Codigo',
            'actor_vial' => 'Persona a quien va dirigido',
            'tema' => 'Tema',
            'intensidad_horaria' => 'Intensidad Horaria',
            'periodicidad_meses' => 'Periodicidad Meses',
            'responsable' => 'Responsable',
            'fecha_inicio_ejecucion' => 'Fecha Inicio Ejecucion',
            'entidad_responsable' => 'Entidad Responsable',
            'recursos' => 'Recursos',
            'numero_aciertos_aprobacion' => 'Numero Aciertos Aprobacion',
            'cantidad_personas_capacitadas_planeacion' => 'Cantidad Personas Capacitadas Planeacion',
            'cantidad_personas_capacitadas_ejecucion' => 'Cantidad Personas Capacitadas Ejecucion',
            'fecha_cumplimiento_inicial' => 'Fecha Cumplimiento Inicial',
            'fecha_cumplimiento' => 'Fecha Cumplimiento',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_modelo_evaluacion' => 'Id Modelo Evaluacion',
            'id_version_pesv' => 'Id Version Pesv',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModeloEvaluacion()
    {
        return $this->hasOne(ModeloEvaluacion::className(), ['id_modelo_evaluacion' => 'id_modelo_evaluacion']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesv()
    {
        return $this->hasOne(VersionPesv::className(), ['id_version_pesv' => 'id_version_pesv']);
    }

    public function getNombre(){
        return $this->modeloEvaluacion->nombre;
    }
}
