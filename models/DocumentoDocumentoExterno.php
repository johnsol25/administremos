<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento_documento_externo".
 *
 * @property int $id_documento_documento_externo
 * @property string $codigo
 * @property string $nombre
 * @property string $descripcion
 * @property int $id_documento_externo
 * @property string $fecha_vencimiento
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 *
 * @property DocumentoExterno $documentoExterno
 */
class DocumentoDocumentoExterno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento_documento_externo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'descripcion', 'id_documento_externo', 'usuario_id', 'activate'], 'required'],
            [['id_documento_externo', 'usuario_id', 'activate'], 'integer'],
            [['fecha_vencimiento', 'fecha_creacion'], 'safe'],
            [['codigo'], 'string', 'max' => 6],
            [['nombre', 'descripcion'], 'string', 'max' => 255],
            [['id_documento_externo'], 'exist', 'skipOnError' => true, 'targetClass' => DocumentoExterno::className(), 'targetAttribute' => ['id_documento_externo' => 'id_documento_externo']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_documento_documento_externo' => 'Documento Documento Externo',
            'codigo' => 'Codigo',
            'nombre' => 'Nombre',
            'descripcion' => 'Nombre Documento',
            'id_documento_externo' => 'Id Documento Externo',
            'fecha_vencimiento' => 'Fecha Vencimiento',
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
}
