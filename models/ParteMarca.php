<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte_marca".
 *
 * @property int $id_parte_marca
 * @property int $parte_id
 * @property int $marca_id
 * @property string $referencia_alterna
 * @property string $descripcion_extension
 * @property int $documento_id
 * @property int $apariencia_fisica_id
 * @property int $contaminante_id
 * @property int $unidad_medida_id Condicion uso
 * @property string $valor_nuevo
 * @property string $valor_limite
 * @property string $valor_impuesto
 * @property int $unidad_medida_garantia
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_tipo_embalaje
 * @property int $id_disposicion_final
 * @property string $valor_garantia
 * @property int $original
 * @property int $id_clase_activo
 * @property int $id_modelo
 * @property string $codigo_barra_id
 *
 * @property LugarFabricacionParte[] $lugarFabricacionPartes
 * @property OrdenParte[] $ordenPartes
 
 * @property Inventario[] $inventarios
 * @property TareaParteMarca[] $tareaParteMarcas 
 
 
 * @property ClaseActivo $claseActivo
 * @property DisposicionFinal $disposicionFinal
 * @property Marca $marca
 * @property Modelo $modelo
 * @property Parte $parte
 * @property TipoEmbalaje $tipoEmbalaje
 * @property SistemaMedidaGarantia $sistemaMedidaGarantia
 * @property ParteMarcaMaterialFabricacion[] $parteMarcaMaterialFabricacions
 * @property MaterialFabricacion[] $materialFabricacions
 * @property ParteMarcaRelacionTmaestra[] $parteMarcaRelacionTmaestras
 * @property ParteMarcaRequisitoAlmacenamiento[] $parteMarcaRequisitoAlmacenamientos
 * @property ParteMarcaUbicacion[] $parteMarcaUbicacions
 */
class ParteMarca extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte_marca';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parte_id', 'marca_id', 'documento_id', 'apariencia_fisica_id', 'contaminante_id', 'unidad_medida_id', 'unidad_medida_garantia', 'usuario_id', 'activate', 'id_tipo_embalaje', 'id_disposicion_final', 'original', 'id_modelo', 'id_clase_activo'], 'integer'],
            [['marca_id', /*'referencia_alterna', 'descripcion_extension',*/ 'usuario_id', 'activate', 'id_tipo_embalaje', 'id_disposicion_final'], 'required'],
            [['valor_nuevo', 'valor_limite', 'valor_impuesto', 'valor_garantia'], 'number'],
            [['fecha_creacion'], 'safe'],
            [['referencia_alterna'], 'string', 'max' => 50],
            [['codigo_barra_id'], 'string', 'max' => 255],
            [['descripcion_extension'], 'string', 'max' => 1000],
            [['id_clase_activo'], 'exist', 'skipOnError' => true, 'targetClass' => ClaseActivo::className(), 'targetAttribute' => ['id_clase_activo' => 'id_clase_activo']],
            [['id_disposicion_final'], 'exist', 'skipOnError' => true, 'targetClass' => DisposicionFinal::className(), 'targetAttribute' => ['id_disposicion_final' => 'id_disposicion_final']],
            [['marca_id'], 'exist', 'skipOnError' => true, 'targetClass' => Marca::className(), 'targetAttribute' => ['marca_id' => 'id_marca']],
            [['id_modelo'], 'exist', 'skipOnError' => true, 'targetClass' => Modelo::className(), 'targetAttribute' => ['id_modelo' => 'id_modelo']],
            [['parte_id'], 'exist', 'skipOnError' => true, 'targetClass' => Parte::className(), 'targetAttribute' => ['parte_id' => 'id_parte']],
            [['id_tipo_embalaje'], 'exist', 'skipOnError' => true, 'targetClass' => TipoEmbalaje::className(), 'targetAttribute' => ['id_tipo_embalaje' => 'id_tipo_embalaje']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte_marca' => 'Id Parte Marca',
            'parte_id' => 'Parte ID',
            'marca_id' => 'Marca ID',
            'referencia_alterna' => 'Referencia Alterna',
            'descripcion_extension' => 'descripción Extensión',
            'documento_id' => 'Documento ID',
            'apariencia_fisica_id' => 'Apariencia Fisica ID',
            'contaminante_id' => 'Contaminante ID',
            'unidad_medida_id' => 'Condicion uso',
            'valor_nuevo' => 'Valor Nuevo',
            'valor_limite' => 'Valor Limite',
            'valor_impuesto' => 'Valor Impuesto',
            'unidad_medida_garantia' => 'Unidad Medida Garantía',
            'usuario_id' => 'Usuario ID',
            'fecha_creacion' => 'Fecha Creacion',
            'activate' => 'Activate',
            'id_tipo_embalaje' => 'Id Tipo Embalaje',
            'id_disposicion_final' => 'Id Disposicion Final',
            'valor_garantia' => 'Valor Garantía',
            'Original' => 'Original',
            'id_clase_activo' => 'Id Clase Activo',
            'id_modelo' => 'Id Modelo',
            'codigo_barra_id' => 'Codigo Barra',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLugarFabricacionPartes()
    {
        return $this->hasMany(LugarFabricacionParte::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrdenPartes()
    {
        return $this->hasMany(OrdenParte::className(), ['parte_marca_id' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClaseActivo()
    {
        return $this->hasOne(ClaseActivo::className(), ['id_clase_activo' => 'id_clase_activo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDisposicionFinal()
    {
        return $this->hasOne(DisposicionFinal::className(), ['id_disposicion_final' => 'id_disposicion_final']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMarca()
    {
        return $this->hasOne(Marca::className(), ['id_marca' => 'marca_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModelo()
    {
        return $this->hasOne(Modelo::className(), ['id_modelo' => 'id_modelo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParte()
    {
        return $this->hasOne(Parte::className(), ['id_parte' => 'parte_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoEmbalaje()
    {
        return $this->hasOne(TipoEmbalaje::className(), ['id_tipo_embalaje' => 'id_tipo_embalaje']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSistemaMedidaGarantia()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'unidad_medida_garantia']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaMaterialFabricacions()
    {
        return $this->hasMany(ParteMarcaMaterialFabricacion::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMaterialFabricacions()
    {
        return $this->hasMany(MaterialFabricacion::className(), ['id_material_fabricacion' => 'id_material_fabricacion'])->viaTable('parte_marca_material_fabricacion', ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaRelacionTmaestras()
    {
        return $this->hasMany(ParteMarcaRelacionTmaestra::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaRequisitoAlmacenamientos()
    {
        return $this->hasMany(ParteMarcaRequisitoAlmacenamiento::className(), ['id_parte_marca' => 'id_parte_marca']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcaUbicacions()
    {
        return $this->hasMany(ParteMarcaUbicacion::className(), ['parte_marca_id' => 'id_parte_marca']);
    }

	/**
	* @return \yii\db\ActiveQuery 
	*/
	public function getTareaParteMarcas() 
	{ 
       return $this->hasMany(TareaParteMarca::className(), ['id_parte_marca' => 'id_parte_marca']); 
	} 

	/**
	* @return \yii\db\ActiveQuery 
	*/
	public function getInventarios()
    {
       return $this->hasMany(Inventario::className(), ['id_parte_marca' => 'id_parte_marca']);
    }
}
