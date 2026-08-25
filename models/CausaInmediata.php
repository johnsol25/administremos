<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "causa_inmediata".
 *
 * @property int $id_causa_inmediata
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TareaPoliticaTmaestra[] $tareaPoliticaTmaestras
 * @property CauInmAccInc[] $cauInmAccIncs
 * @property CauInmInvAccInc[] $cauInmInvAccIncs
 * @property CausaInmediataArea[] $causaInmediataAreas
 * @property CausaInmediataTareaPolitica[] $causaInmediataTareaPoliticas
 */
class CausaInmediata extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'causa_inmediata';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate'], 'required'],
            [['usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_causa_inmediata' => 'Id Causa Inmediata',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTareaPoliticaTmaestras()
    {
        return $this->hasMany(TareaPoliticaTmaestra::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauInmAccIncs()
    {
        return $this->hasMany(CauInmAccInc::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCauInmInvAccIncs()
    {
        return $this->hasMany(CauInmInvAccInc::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediataAreas()
    {
        return $this->hasMany(CausaInmediataArea::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCausaInmediataTareaPoliticas()
    {
        return $this->hasMany(CausaInmediataTareaPolitica::className(), ['id_causa_inmediata' => 'id_causa_inmediata']);
    }
}
