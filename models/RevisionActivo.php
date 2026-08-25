<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "revision_activo".
 *
 * @property int $id_revision
 * @property int $id_activo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Activo $activo
 * @property Revision $revision
 */
class RevisionActivo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'revision_activo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_revision', 'id_activo', 'usuario_id', 'fecha_creacion', 'activate'], 'required'],
            [['id_revision', 'id_activo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_revision', 'id_activo', 'fecha_creacion', 'activate'], 'unique', 'targetAttribute' => ['id_revision', 'id_activo', 'fecha_creacion', 'activate']],
            [['id_activo'], 'exist', 'skipOnError' => true, 'targetClass' => Activo::className(), 'targetAttribute' => ['id_activo' => 'id_activo']],
            [['id_revision'], 'exist', 'skipOnError' => true, 'targetClass' => Revision::className(), 'targetAttribute' => ['id_revision' => 'id_revision']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_revision' => 'Id Revision',
            'id_activo' => 'Id Activo',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivo()
    {
        return $this->hasOne(Activo::className(), ['id_activo' => 'id_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRevision()
    {
        return $this->hasOne(Revision::className(), ['id_revision' => 'id_revision']);
    }
}
