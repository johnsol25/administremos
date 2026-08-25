<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca_relacion_tmaestra".
 *
 * @property string $fecha_creacion
 * @property int $usuario_id
 * @property int $activate
 * @property int $id_tipo_fabricacion
 * @property int $id_parte_marca
 * @property int $id_calidad_repuesto
 * @property int $id_intervalo_volumen
 * @property int $id_intervalo_peso
 * @property int $caducidad
 *
 * @property CalidadRepuesto $calidadRepuesto
 * @property IntervaloPeso $intervaloPeso
 * @property IntervaloVolumen $intervaloVolumen
 * @property ParteMarca $parteMarca
 * @property TipoFabricacion $tipoFabricacion
 */
class ParteMarcaRelacionTmaestra extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca_relacion_tmaestra';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fecha_creacion', 'usuario_id', 'activate', 'id_tipo_fabricacion', 'id_parte_marca', 'id_calidad_repuesto', 'id_intervalo_volumen', 'id_intervalo_peso', 'caducidad'], 'required'],
            [['fecha_creacion'], 'safe'],
            [['usuario_id', 'activate', 'id_tipo_fabricacion', 'id_parte_marca', 'id_calidad_repuesto', 'id_intervalo_volumen', 'id_intervalo_peso', 'caducidad'], 'integer'],
            [['fecha_creacion', 'id_tipo_fabricacion', 'id_parte_marca', 'id_calidad_repuesto'], 'unique', 'targetAttribute' => ['fecha_creacion', 'id_tipo_fabricacion', 'id_parte_marca', 'id_calidad_repuesto']],
            [['id_calidad_repuesto'], 'exist', 'skipOnError' => true, 'targetClass' => CalidadRepuesto::className(), 'targetAttribute' => ['id_calidad_repuesto' => 'id_calidad_repuesto']],
            [['id_intervalo_peso'], 'exist', 'skipOnError' => true, 'targetClass' => IntervaloPeso::className(), 'targetAttribute' => ['id_intervalo_peso' => 'id_intervalo_peso']],
            [['id_intervalo_volumen'], 'exist', 'skipOnError' => true, 'targetClass' => IntervaloVolumen::className(), 'targetAttribute' => ['id_intervalo_volumen' => 'id_intervalo_volumen']],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
            [['id_tipo_fabricacion'], 'exist', 'skipOnError' => true, 'targetClass' => TipoFabricacion::className(), 'targetAttribute' => ['id_tipo_fabricacion' => 'id_tipo_fabricacion']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'fecha_creacion' => 'Fecha Creacion',
            'usuario_id' => 'Usuario ID',
            'activate' => 'Activate',
            'id_tipo_fabricacion' => 'Id Tipo Fabricacion',
            'id_parte_marca' => 'Id Parte Marca',
            'id_calidad_repuesto' => 'Id Calidad Repuesto',
            'id_intervalo_volumen' => 'Id Intervalo Volumen',
            'id_intervalo_peso' => 'Id Intervalo Peso',
            'caducidad' => 'Caducidad',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCalidadRepuesto()
    {
        return $this->hasOne(CalidadRepuesto::className(), ['id_calidad_repuesto' => 'id_calidad_repuesto']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIntervaloPeso()
    {
        return $this->hasOne(IntervaloPeso::className(), ['id_intervalo_peso' => 'id_intervalo_peso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIntervaloVolumen()
    {
        return $this->hasOne(IntervaloVolumen::className(), ['id_intervalo_volumen' => 'id_intervalo_volumen']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarca()
    {
        return $this->hasOne(ParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoFabricacion()
    {
        return $this->hasOne(TipoFabricacion::className(), ['id_tipo_fabricacion' => 'id_tipo_fabricacion']);
    }
}
