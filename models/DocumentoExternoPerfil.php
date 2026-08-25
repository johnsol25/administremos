<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento_externo_perfil".
 *
 * @property int $id_documento_externo
 * @property int $id_perfil
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property DocumentoExterno $documentoExterno
 * @property Perfil $perfil
 */
class DocumentoExternoPerfil extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento_externo_perfil';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_documento_externo', 'id_perfil', 'usuario_id'], 'required'],
            [['id_documento_externo', 'id_perfil', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_documento_externo', 'id_perfil','activate','fecha_creacion'], 'unique', 'targetAttribute' => ['id_documento_externo', 'id_perfil','activate','fecha_creacion']],
            [['id_documento_externo'], 'exist', 'skipOnError' => true, 'targetClass' => DocumentoExterno::className(), 'targetAttribute' => ['id_documento_externo' => 'id_documento_externo']],
            [['id_perfil'], 'exist', 'skipOnError' => true, 'targetClass' => Perfil::className(), 'targetAttribute' => ['id_perfil' => 'id_perfil']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_documento_externo' => 'Id Documento Externo',
            'id_perfil' => 'Id Perfil',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentoExterno()
    {
        return $this->hasOne(DocumentoExterno::className(), ['id_documento_externo' => 'id_documento_externo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPerfil()
    {
        return $this->hasOne(Perfil::className(), ['id_perfil' => 'id_perfil']);
    }
}
