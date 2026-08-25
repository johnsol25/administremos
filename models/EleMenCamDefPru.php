<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ele_men_cam_def_pru".
 *
 * @property int $id_ele_men_cam_def_pru
 * @property int $id_elemento
 * @property int $id_campo
 * @property int $id_definicion_prueba
 * @property int $peso
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $usuario_id
 * @property int $id_version_pesv
 *
 * @property DefinicionPrueba $definicionPrueba
 * @property ElementoMenuCampo $versionPesv
 */
class EleMenCamDefPru extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ele_men_cam_def_pru';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_elemento', 'id_campo', 'id_definicion_prueba', 'peso', 'activate', 'usuario_id', 'id_version_pesv'], 'required'],
            [['id_elemento', 'id_campo', 'id_definicion_prueba', 'peso', 'activate', 'usuario_id', 'id_version_pesv'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_definicion_prueba'], 'exist', 'skipOnError' => true, 'targetClass' => DefinicionPrueba::className(), 'targetAttribute' => ['id_definicion_prueba' => 'id_definicion_prueba']],
            [['id_version_pesv', 'id_elemento', 'id_campo'], 'exist', 'skipOnError' => true, 'targetClass' => ElementoMenuCampo::className(), 'targetAttribute' => ['id_version_pesv' => 'id_version_pesv', 'id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_ele_men_cam_def_pru' => 'Id Ele Men Cam Def Pru',
            'id_elemento' => 'Id Elemento',
            'id_campo' => 'Id Campo',
            'id_definicion_prueba' => 'Id Definicion Prueba',
            'peso' => 'Peso',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'usuario_id' => 'Usuario ID',
            'id_version_pesv' => 'Id Version Pesv',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefinicionPrueba()
    {
        return $this->hasOne(DefinicionPrueba::className(), ['id_definicion_prueba' => 'id_definicion_prueba']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getVersionPesv()
    {
        return $this->hasOne(ElementoMenuCampo::className(), ['id_version_pesv' => 'id_version_pesv', 'id_elemento' => 'id_elemento', 'id_campo' => 'id_campo']);
    }
}
