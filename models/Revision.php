<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "revision".
 *
 * @property int $id_revision
 * @property string $codigo
 * @property string $nombre
 * @property int $id_tipo_alistamiento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property TipoAlistamiento $tipoAlistamiento
 * @property RevisionActivo[] $revisionActivos
 * @property Activo[] $activos
 */
class Revision extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'revision';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'id_tipo_alistamiento', 'usuario_id', 'activate'], 'required'],
            [['id_tipo_alistamiento', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre'], 'string', 'max' => 255],
            [['id_tipo_alistamiento'], 'exist', 'skipOnError' => true, 'targetClass' => TipoAlistamiento::className(), 'targetAttribute' => ['id_tipo_alistamiento' => 'id_tipo_alistamiento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_revision' => 'Id Revision',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'id_tipo_alistamiento' => 'Id Tipo Alistamiento',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoAlistamiento()
    {
        return $this->hasOne(TipoAlistamiento::className(), ['id_tipo_alistamiento' => 'id_tipo_alistamiento']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRevisionActivos()
    {
        return $this->hasMany(RevisionActivo::className(), ['id_revision' => 'id_revision']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getActivos()
    {
        return $this->hasMany(Activo::className(), ['id_activo' => 'id_activo'])->viaTable('revision_activo', ['id_revision' => 'id_revision']);
    }
}
