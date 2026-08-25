<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento_externo_parte".
 *
 * @property int $id_parte
 * @property int $id_documento_externo
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property DocumentoExterno $documentoExterno
 * @property Parte $parte
 */
class DocumentoExternoParte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento_externo_parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_parte', 'id_documento_externo', 'usuario_id', 'activate'], 'required'],
            [['id_parte', 'id_documento_externo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_documento_externo'], 'exist', 'skipOnError' => true, 'targetClass' => DocumentoExterno::className(), 'targetAttribute' => ['id_documento_externo' => 'id_documento_externo']],
            [['id_parte'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['id_parte' => 'id_parte']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte' => 'Id Parte',
            'id_documento_externo' => 'Id Documento Externo',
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
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'id_parte']);
    }
}
