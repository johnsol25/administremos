<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "indicador_pesv_elemento".
 *
 * @property int $id_indicador_pesv_elemento
 * @property int $id_indicador_pesv
 * @property int $id_elemento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property ElementoMenu $elemento
 * @property IndicadorPesv $indicadorPesv
 */
class IndicadorPesvElemento extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'indicador_pesv_elemento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_indicador_pesv', 'id_elemento', 'usuario_id', 'activate'], 'required'],
            [['id_indicador_pesv', 'id_elemento', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_elemento'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenu::className(), 'targetAttribute' => ['id_elemento' => 'id_elemento']],
            [['id_indicador_pesv'], 'exist', 'skipOnError' => true, 'targetClass' => IndicadorPesv::className(), 'targetAttribute' => ['id_indicador_pesv' => 'id_indicador_pesv']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_indicador_pesv_elemento' => 'Id Indicador Pesv Elemento',
            'id_indicador_pesv' => 'Id Indicador Pesv',
            'id_elemento' => 'Id Elemento',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElemento()
    {
        return $this->hasOne(ElementoMenu::className(), ['id_elemento' => 'id_elemento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIndicadorPesv()
    {
        return $this->hasOne(IndicadorPesv::className(), ['id_indicador_pesv' => 'id_indicador_pesv']);
    }
}
