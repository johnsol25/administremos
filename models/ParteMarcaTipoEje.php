<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca_tipo_eje".
 *
 * @property int $id_parte_marca_tipo_eje
 * @property int $id_parte_marca
 * @property int $id_tipo_eje
 * @property int $id_sistema_medida
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property string $valor
 *
 * @property ParteMarca $parteMarca
 * @property SistemaMedida $sistemaMedida
 * @property TipoEje $tipoEje
 */
class ParteMarcaTipoEje extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca_tipo_eje';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte_marca', 'id_tipo_eje', 'id_sistema_medida', 'usuario_id', 'activate', 'valor'], 'required'],
            [['id_parte_marca', 'id_tipo_eje', 'id_sistema_medida', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['valor'], 'number'],
            [['id_parte_marca'], 'exist', 'skipOnError' => true, 'targetClass' => ParteMarca::className(), 'targetAttribute' => ['id_parte_marca' => 'id_parte_marca']],
            [['id_sistema_medida'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['id_sistema_medida' => 'id_sistema_medida']],
            [['id_tipo_eje'], 'exist', 'skipOnError' => true, 'targetClass' => TipoEje::className(), 'targetAttribute' => ['id_tipo_eje' => 'id_tipo_eje']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_marca_tipo_eje' => 'Id Parte Marca Tipo Eje',
            'id_parte_marca' => 'Id Parte Marca',
            'id_tipo_eje' => 'Id Tipo Eje',
            'id_sistema_medida' => 'Id Sistema Medida',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'valor' => 'Valor',
        ];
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
    public function getSistemaMedida()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'id_sistema_medida']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoEje()
    {
        return $this->hasOne(TipoEje::className(), ['id_tipo_eje' => 'id_tipo_eje']);
    }
}
