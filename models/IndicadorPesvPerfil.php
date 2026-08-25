<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "indicador_pesv_perfil".
 *
 * @property int $id_indicador_pesv
 * @property int $id_perfil
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property IndicadorPesv $indicadorPesv
 * @property Perfil $perfil
 */
class IndicadorPesvPerfil extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'indicador_pesv_perfil';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_indicador_pesv', 'id_perfil', 'usuario_id','fecha_creacion','activate'], 'required'],
            [['id_indicador_pesv', 'id_perfil', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_indicador_pesv', 'id_perfil','fecha_creacion','activate'], 'unique', 'targetAttribute' => ['id_indicador_pesv', 'id_perfil','fecha_creacion','activate']],
            [['id_indicador_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => IndicadorPesv::className(), 'targetAttribute' => ['id_indicador_pesv' => 'id_indicador_pesv']],
            [['id_perfil'], 'exist', 'skipOnError' => true, 'targetClass' => Perfil::className(), 'targetAttribute' => ['id_perfil' => 'id_perfil']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_indicador_pesv' => 'Id Indicador Pesv',
            'id_perfil' => 'Id Perfil',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesv()
    {
        return $this->hasOne(IndicadorPesv::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfil()
    {
        return $this->hasOne(Perfil::className(), ['id_perfil' => 'id_perfil']);
    }
}
