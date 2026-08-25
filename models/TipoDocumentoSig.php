<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "tipo_documento_sig".
 *
 * @property int $id_tipo_documento_sig
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * 
 * @property DocumentoExterno[] $documentoExternos
 */
class TipoDocumentoSig extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tipo_documento_sig';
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
            'id_tipo_documento_sig' => 'Id Tipo Documento Sig',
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
	public function getDocumentoExternos()
	{ 
		return $this->hasMany(DocumentoExterno::className(), ['id_tipo_documento_sig' => 'id_tipo_documento_sig']); 
	}
}
