<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documento_externo".
 *
 * @property int $id_documento_externo
 * @property string $codigo
 * @property string $nombre
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_empresa
 * @property string $edicion
 * @property string $fecha_edicion
 * @property int $id_norma_iso
 * @property int $id_tipo_documento_sig
 * @property int $id_clasificacion
 * @property string $descripcion
 *
 * @property Parte $parte
 * @property DocumentoDocumentoExterno[] $documentoDocumentoExternos
 * @property NormaIso $normaIso
 * @property TipoDocumentoSig $tipoDocumentoSig
 * @property DocumentoExternoArea[] $documentoExternoAreas
*  @property Area[] $areas 
*  @property DocumentoExternoPerfil[] $documentoExternoPerfils
*  @property Perfil[] $perfils 
 */
class DocumentoExterno extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documento_externo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['codigo', 'nombre', 'usuario_id', 'activate', 'id_empresa', 'id_tipo_documento_sig', 'id_clasificacion'], 'required'],
            [['usuario_id', 'activate', 'id_empresa', 'id_norma_iso', 'id_tipo_documento_sig', 'id_clasificacion'], 'integer'],
            [['fecha_creacion', 'fecha_edicion'], 'safe'],
            [['descripcion'], 'string'],
            [['codigo'], 'string', 'max' => 20],
            [['nombre'], 'string', 'max' => 255],
            [['edicion'], 'string', 'max' => 50],
            [['id_norma_iso'], 'exist', 'skipOnError' => true, 'targetClass' => NormaIso::className(), 'targetAttribute' => ['id_norma_iso' => 'id_norma_iso']],
            [['id_tipo_documento_sig'], 'exist', 'skipOnError' => true, 'targetClass' => TipoDocumentoSig::className(), 'targetAttribute' => ['id_tipo_documento_sig' => 'id_tipo_documento_sig']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
        	'id_area' =>'Área',
            'id_documento_externo' => 'Id Documento Externo',
            'codigo' => 'Código',
            'nombre' => 'Nombre',
            'usuario_id' => 'Usuario Creador',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_empresa' => 'Id Empresa',
            'edicion' => 'Edición',
			'fecha_edicion' => 'Fecha Edición',
            'id_tipo_documento_sig' => 'Tipo Documento Sig',
            'id_norma_iso' => 'Norma Iso',
            'id_clasificacion' => 'Clasificación',
            'descripcion' => 'Descripción',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentoDocumentoExternos()
    {
        return $this->hasMany(DocumentoDocumentoExterno::className(), ['id_documento_externo' => 'id_documento_externo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNormaIso()
    {
        return $this->hasOne(NormaIso::className(), ['id_norma_iso' => 'id_norma_iso']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoDocumentoSig()
    {
        return $this->hasOne(TipoDocumentoSig::className(), ['id_tipo_documento_sig' => 'id_tipo_documento_sig']);
    }

	/** 
    * @return \yii\db\ActiveQuery 
    */ 
   public function getDocumentoExternoAreas() 
   { 
       return $this->hasMany(DocumentoExternoArea::className(), ['id_documento_externo' => 'id_documento_externo']); 
   } 
 
   /** 
    * @return \yii\db\ActiveQuery 
    */ 
   public function getAreas() 
   { 
       return $this->hasMany(Area::className(), ['id_area' => 'id_area'])->viaTable('documento_externo_area', ['id_documento_externo' => 'id_documento_externo']); 
   } 
 
   /** 
    * @return \yii\db\ActiveQuery 
    */ 
   public function getDocumentoExternoPerfil() 
   { 
       return $this->hasMany(DocumentoExternoPerfil::className(), ['id_documento_externo' => 'id_documento_externo']); 
   } 
 
   /** 
    * @return \yii\db\ActiveQuery 
    */ 
   public function getPerfil() 
   { 
       return $this->hasMany(Perfil::className(), ['id_perfil' => 'id_perfil'])->viaTable('documento_externo_perfil', ['id_documento_externo' => 'id_documento_externo']); 
   } 

}
