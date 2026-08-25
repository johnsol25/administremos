<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cierre_accidente_incidente".
 *
 * @property int $id_cierre_accidente_incidente
 * @property int $id_fallo_disciplinario
 * @property int $id_estado_evento
 * @property string $severidad
 * @property int $id_accidentes_incidentes
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $cierre_definitivo
 *
 * @property AccidentesIncidentes $accidentesIncidentes
 * @property EstadoEvento $estadoEvento
 * @property FalloDisciplinario $falloDisciplinario
 */
class CierreAccidenteIncidente extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cierre_accidente_incidente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_fallo_disciplinario', 'id_estado_evento', 'severidad', 'id_accidentes_incidentes', 'usuario_id'], 'required'],
            [['id_fallo_disciplinario', 'id_estado_evento', 'id_accidentes_incidentes', 'usuario_id', 'activate', 'cierre_definitivo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['severidad'], 'string', 'max' => 255],
            [['id_accidentes_incidentes'], 'exist', 'skipOnError' => true, 'targetClass' => AccidentesIncidentes::className(), 'targetAttribute' => ['id_accidentes_incidentes' => 'id_accidentes_incidentes']],
            [['id_estado_evento'], 'exist', 'skipOnError' => true, 'targetClass' => EstadoEvento::className(), 'targetAttribute' => ['id_estado_evento' => 'id_estado_evento']],
            [['id_fallo_disciplinario'], 'exist', 'skipOnError' => true, 'targetClass' => FalloDisciplinario::className(), 'targetAttribute' => ['id_fallo_disciplinario' => 'id_fallo_disciplinario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cierre_accidente_incidente' => 'Id Cierre Accidente Incidente',
            'id_fallo_disciplinario' => 'Id Fallo Disciplinario',
            'id_estado_evento' => 'Id Estado Evento',
            'severidad' => 'Severidad',
            'id_accidentes_incidentes' => 'Id Accidentes Incidentes',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'cierre_definitivo' => 'Cierre Definitivo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccidentesIncidentes()
    {
        return $this->hasOne(AccidentesIncidentes::className(), ['id_accidentes_incidentes' => 'id_accidentes_incidentes']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEstadoEvento()
    {
        return $this->hasOne(EstadoEvento::className(), ['id_estado_evento' => 'id_estado_evento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFalloDisciplinario()
    {
        return $this->hasOne(FalloDisciplinario::className(), ['id_fallo_disciplinario' => 'id_fallo_disciplinario']);
    }
}
