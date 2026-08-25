<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "resultado_indicador_pesv".
 *
 * @property int $id_resultado_indicador_pesv
 * @property string $periodo
 * @property int $planeadas
 * @property int $ejecutadas
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_indicador_pesv
 * @property int $id_version_pesv
 *
 * @property IndicadorPesv $indicadorPesv
 */
class ResultadoIndicadorPesv extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resultado_indicador_pesv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['periodo', 'planeadas', 'ejecutadas', 'usuario_id', 'id_indicador_pesv'], 'required'],
            [['planeadas', 'ejecutadas', 'usuario_id', 'activate', 'id_indicador_pesv'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['periodo'], 'string', 'max' => 50],
  
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_resultado_indicador_pesv' => 'Id Resultado Indicador Pesv',
            'periodo' => 'Periodo',
            'planeadas' => 'Planeadas',
            'ejecutadas' => 'Ejecutadas',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_indicador_pesv' => 'Id Indicador Pesv',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesv()
    {
        return $this->hasOne(IndicadorPesv::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }
}
