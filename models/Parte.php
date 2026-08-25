<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "parte".
 *
 * @property int $id_parte
 * @property string $codigo
 * @property string $referencia_principal
 * @property string $referencia_inteligente
 * @property string $nombre
 * @property string $ubicacion
 * @property int $parte_id
 * @property string $nombre_fabricante
 * @property int $unidad_medida_compra_id
 * @property int $cantidad_medida_compra
 * @property int $unidad_medida_adicional_id
 * @property int $cantidad_medida_adicional
 * @property int $grupo_inventario_id
 * @property int $codigo_barra_id
 * @property int $documento_id
 * @property int $id_empresa
 * @property int $usuario_id
 * @property string $fecha_creacion
 * @property int $activate
 * @property int $id_estructura_arbol
 * @property int $is_activo
 * @property int $id_serial
 * @property int $periodo_cubrimiento_lote_economico 
 * @property string $icono
 * @property int $id_cuenta_contable 
 * @property int $id_tipo_inventario 
 * @property int $id_tipo_repuesto_inventario
 * @property int $id_politica_mantenimiento
 * @property int $cantidad_en_activo_mayor
 * @property int $id_grupo_impositivo
 * @property int $alerta_consumo
 *
 * @property GrupoInventario $grupoInventario
 * @property GrupoImpositivo $grupoImpositivo
 * @property Seriales $serial
 * @property SistemaMedida $unidadMedidaCompra
 * @property SistemaMedida $unidadMedidaAdicional
 * @property TipoInventario $tipoInventario
 * @property ParteAgrupacionKit[] $parteAgrupacionKits
 * @property AgrupacionKit[] $agrupacionKits
 * @property TipoRepuestoInventario $tipoRepuestoInventario
 * @property ParteParteAtributo[] $parteParteAtributos
 * @property ParteTareaTeorica[] $parteTareaTeoricas
 * @property ParteMarca[] $parteMarcas
 * @property Documento[] $documentos
 * @property CuentaContable $cuentaContable 
 
 * @property EstructuraArbol $estructuraArbol
 */
class Parte extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'parte';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['referencia_principal', 'referencia_inteligente', 'nombre', 'parte_id', 'nombre_fabricante', 'grupo_inventario_id', 'id_empresa', 'usuario_id', 'is_activo', 'activate'], 'required'],
            [['parte_id', 'unidad_medida_compra_id', 'cantidad_medida_compra', 'unidad_medida_adicional_id', 'cantidad_medida_adicional', 'grupo_inventario_id', 'codigo_barra_id', 'documento_id', 'id_empresa', 'usuario_id', 'activate', 'id_estructura_arbol', 'is_activo', 'id_serial', 'periodo_cubrimiento_lote_economico', 'id_cuenta_contable', 'id_tipo_inventario', 'id_tipo_repuesto_inventario','id_politica_mantenimiento','id_lugar_almacenamiento','id_grupo_impositivo','id_clasificacion_abc', 'alerta_consumo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['cantidad_en_activo_mayor', 'cantidad_reorden'], 'number'],
            [['codigo', 'referencia_inteligente'], 'string', 'max' => 50],
            [['referencia_principal', 'nombre', 'nombre_fabricante', 'icono', 'ubicacion'], 'string', 'max' => 255],
            [['grupo_inventario_id'], 'exist', 'skipOnError' => true, 'targetClass' => GrupoInventario::className(), 'targetAttribute' => ['grupo_inventario_id' => 'id_grupo_inventario']],
            [['id_grupo_impositivo'], 'exist', 'skipOnError' => true, 'targetClass' => GrupoImpositivo::className(), 'targetAttribute' => ['id_grupo_impositivo' => 'id_grupo_impositivo']],
            [['id_serial'], 'exist', 'skipOnError' => true, 'targetClass' => Seriales::className(), 'targetAttribute' => ['id_serial' => 'id_serial']],
            [['unidad_medida_compra_id'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['unidad_medida_compra_id' => 'id_sistema_medida']],
            [['unidad_medida_adicional_id'], 'exist', 'skipOnError' => true, 'targetClass' => SistemaMedida::className(), 'targetAttribute' => ['unidad_medida_adicional_id' => 'id_sistema_medida']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_parte' => 'Id Parte',
            'codigo' => 'Codigo',
            'referencia_principal' => 'Referencia según fabricante (OEM)',
            'referencia_inteligente' => 'Referencia Inteligente',
            'nombre' => 'Nombre según la empresa',
            'parte_id' => 'Número serial',
            'nombre_fabricante' => 'Nombre según Fabricante (OEM)',
            'unidad_medida_compra_id' => 'Unidad medida',
            'cantidad_medida_compra' => 'Cantidad lote económico',
            'unidad_medida_adicional_id' => 'Unidad medida',
            'cantidad_medida_adicional' => 'Cantidad lote económico',
            'grupo_inventario_id' => 'Subgrupo inventario',
            'codigo_barra_id' => 'Código Barra',
            'documento_id' => 'Documento ID',
            'id_empresa' => 'Id Empresa',
            'usuario_id' => 'Usuario ID',
			'id_politica_mantenimiento' => 'politica mantenimiento',
            'fecha_creacion' => 'Fecha Creación',
            'activate' => 'Estado',
            'id_estructura_arbol' => 'Nodo padre de la parte',
            'is_activo' => 'Parte se comporta como activo',
            'id_serial' => 'Serial',
            'periodo_cubrimiento_lote_economico' => 'Per. cubrimiento lote eco.(días)',
            'icono' => 'Icono',
            'Documentos' => 'documentos',
			'id_cuenta_contable' => 'Cuenta Contable Orden Compra',
			'id_tipo_inventario' => 'Tipo Inventario',
            'id_tipo_repuesto_inventario' => 'Tipo Repuesto Inventario',
			'cantidad_en_activo_mayor' => 'Cant. que trae el activo mayor',
			'ubicacion' => 'Ubicación',
            'id_lugar_almacenamiento'=>'Lugar de almacenamiento en bodega',
            'id_grupo_impositivo'=>'Grupo Impositivo',
            'id_clasificacion_abc'=>'Clasificación ABC',
            'cantidad_reorden' => 'Cantidad Re-Orden',
            'alerta_consumo' => 'Alerta Correctivo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoInventario()
    {
        return $this->hasOne(GrupoInventario::className(), ['id_grupo_inventario' => 'grupo_inventario_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoImpositivo()
    {
        return $this->hasOne(GrupoImpositivo::className(), ['id_grupo_impositivo' => 'id_grupo_impositivo']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
	public function getEstructuraArbol() 
	{ 
		return $this->hasOne(EstructuraArbol::className(), ['id_estructura_arbol' => 'id_estructura_arbol']); 
	} 
 
   /** 
     * @return \yii\db\ActiveQuery
     */
    public function getSerial()
    {
        return $this->hasOne(Seriales::className(), ['id_serial' => 'id_serial']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUnidadMedidaCompra()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'unidad_medida_compra_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUnidadMedidaAdicional()
    {
        return $this->hasOne(SistemaMedida::className(), ['id_sistema_medida' => 'unidad_medida_adicional_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteAgrupacionKits()
    {
        return $this->hasMany(ParteAgrupacionKit::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAgrupacionKits()
    {
        return $this->hasMany(AgrupacionKit::className(), ['id_agrupacion_kit' => 'id_agrupacion_kit'])->viaTable('parte_agrupacion_kit', ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTipoRepuestoInventario()
    {
        return $this->hasOne(TipoRepuestoInventario::className(), ['id_tipo_repuesto_inventario' => 'id_tipo_repuesto_inventario']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteParteAtributos()
    {
        return $this->hasMany(ParteParteAtributo::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteTareaTeoricas()
    {
        return $this->hasMany(ParteTareaTeorica::className(), ['id_parte' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParteMarcas()
    {
        return $this->hasMany(ParteMarca::className(), ['parte_id' => 'id_parte']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentos()
    {
        return $this->hasOne(Documento::className(), ['id_parte' => 'id_parte']);
    }
	
   /** 
    * @return \yii\db\ActiveQuery 
    */ 
    public function getCuentaContable() 
    { 
       return $this->hasOne(CuentaContable::className(), ['id_cuenta_contable' => 'id_cuenta_contable']); 
    }
   
    /** 
    * @return \yii\db\ActiveQuery 
    */ 
    public function getTipoInventario() 
    { 
       return $this->hasOne(TipoInventario::className(), ['id_tipo_inventario' => 'id_tipo_inventario']); 
    }
}
