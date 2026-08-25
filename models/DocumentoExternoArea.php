<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento_externo_area".
 *
 * @property int $id_documento_externo
 * @property int $id_area
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property Area $area
 * @property DocumentoExterno $documentoExterno
 */
class DocumentoExternoArea extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento_externo_area';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_documento_externo', 'id_area', 'usuario_id'], 'required'],
            [['id_documento_externo', 'id_area', 'usuario_id', 'activate'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['id_documento_externo', 'id_area','activate','fecha_creacion'], 'unique', 'targetAttribute' => ['id_documento_externo', 'id_area','activate','fecha_creacion']],
            [['id_area'], 'exist', 'skipOnError' => true, 'targetClass' => Area::className(), 'targetAttribute' => ['id_area' => 'id_area']],
            [['id_documento_externo'], 'exist', 'skipOnError' => true, 'targetClass' => DocumentoExterno::className(), 'targetAttribute' => ['id_documento_externo' => 'id_documento_externo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_documento_externo' => 'Id Documento Externo',
            'id_area' => 'Id Area',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea()
    {
        return $this->hasOne(Area::className(), ['id_area' => 'id_area']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentoExterno()
    {
        return $this->hasOne(DocumentoExterno::className(), ['id_documento_externo' => 'id_documento_externo']);
    }
}
